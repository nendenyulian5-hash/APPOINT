<?php

namespace App\Http\Controllers;

use App\Models\PengaturanLokasi;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    public function riwayat()
    {
        $presensis = Presensi::with('jadwalApel')
            ->where('user_id', Auth::id())
            ->latest('tanggal_presensi')
            ->latest('jam_presensi')
            ->get();

        return view('pegawai.riwayat', compact('presensis'));
    }

public function index()
{
    $sekarang = now();
    $lokasi = PengaturanLokasi::first();

    $jadwalHariIni = \App\Models\JadwalApel::whereDate(
        'tanggal',
        $sekarang->toDateString()
    )->orderBy('jam_mulai')->get();

    $jadwalAktif = $jadwalHariIni->first(function ($jadwal) use ($sekarang) {
        $mulai = \Carbon\Carbon::parse(
            $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_mulai
        );

        $selesai = \Carbon\Carbon::parse(
            $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_selesai
        );

        return $sekarang->betweenIncluded($mulai, $selesai);
    });

    $jadwalSelesai = $jadwalHariIni->filter(function ($jadwal) use ($sekarang) {
        $selesai = \Carbon\Carbon::parse(
            $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_selesai
        );

        return $sekarang->gt($selesai);
    });

    $sudahPresensi = false;

    if ($jadwalAktif) {
        $sudahPresensi = Presensi::where('user_id', Auth::id())
            ->where('jadwal_apel_id', $jadwalAktif->id)
            ->exists();
    }

    return view('pegawai.presensi', compact(
        'jadwalAktif',
        'jadwalSelesai',
        'jadwalHariIni',
        'sudahPresensi',
        'lokasi'
    ));
}

public function simpanKonfirmasi(Request $request)
{
    $data = $request->validate([
        'jadwal_apel_id' => ['required', 'exists:jadwal_apels,id'],
        'status' => ['required', 'in:sakit,izin,dinas_luar'],
        'keterangan' => ['required', 'string', 'min:3', 'max:1000'],
        'bukti_foto' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
        'lampiran' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
    ], [
        'status.in' => 'Pilih status Sakit atau Izin.',
        'keterangan.required' => 'Keterangan wajib diisi.',
        'keterangan.min' => 'Keterangan minimal 3 karakter.',
        'bukti_foto.required' => 'Bukti foto wajib diunggah.',
        'bukti_foto.image' => 'Bukti foto harus berupa gambar.',
        'bukti_foto.mimes' => 'Bukti foto harus berformat JPG, JPEG, PNG, atau WEBP.',
        'bukti_foto.max' => 'Ukuran bukti foto maksimal 2 MB.',
    ]);

    $jadwal = \App\Models\JadwalApel::findOrFail(
        $data['jadwal_apel_id']
    );

    $mulai = \Carbon\Carbon::parse(
        $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_mulai
    );

    $selesai = \Carbon\Carbon::parse(
        $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_selesai
    );

    if (now()->gt($selesai)) {
        return back()->withErrors([
            'konfirmasi' => 'Waktu konfirmasi kehadiran sudah berakhir.',
        ])->withInput();
    }

    if (!$jadwal->tanggal->isToday()) {
        return back()->withErrors([
            'konfirmasi' => 'Konfirmasi hanya dapat dilakukan untuk jadwal hari ini.',
        ])->withInput();
    }

    $sudahAda = Presensi::where('user_id', auth()->id())
        ->where('jadwal_apel_id', $jadwal->id)
        ->exists();

    if ($sudahAda) {
        return back()->withErrors([
            'konfirmasi' => 'Presensi untuk jadwal ini sudah tercatat.',
        ])->withInput();
    }

    // Simpan foto
    $buktiFoto = $request->file('bukti_foto')
        ->store('bukti-presensi', 'public');

    $lampiran = $request->hasFile('lampiran')
    ? $request->file('lampiran')->store('lampiran-presensi', 'public')
    : null;

    Presensi::create([
        'user_id' => auth()->id(),
        'jadwal_apel_id' => $jadwal->id,
        'tanggal_presensi' => $jadwal->tanggal,
        'jam_presensi' => now()->format('H:i:s'),
        'lokasi' => null,
        'status' => $data['status'],
        'keterangan' => $data['keterangan'],
        'bukti_foto' => $buktiFoto,
        'lampiran' => $lampiran,
    ]);

    return redirect()
        ->route('pegawai.dashboard')
        ->with('success', 'Konfirmasi kehadiran berhasil disimpan.');
}
}