<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Presensi;
use App\Models\PengaturanLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\QrPresensi;
use App\Models\JadwalApel;
use Illuminate\Support\Str;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;


class QrPresensiController extends Controller
{
public function generate(JadwalApel $jadwal)
{
    // Cek apakah sudah ada QR aktif untuk jadwal ini
    $qr = QrPresensi::where('jadwal_apel_id', $jadwal->id)
        ->where('aktif', true)
        ->first();

    // Kalau belum ada, baru buat QR baru
    if (!$qr) {
        $qr = QrPresensi::create([
            'jadwal_apel_id' => $jadwal->id,
            'token' => Str::random(64),
            'aktif' => true,
        ]);
    }

    // Isi QR berupa URL yang bisa dibuka setelah discan
    $builder = new Builder(
        writer: new PngWriter(),
        data: route('qr.scan', $qr->token),
        size: 300,
        margin: 10
    );

    $result = $builder->build();

    $qrImage = base64_encode($result->getString());

    return view('admin.qr', compact('jadwal', 'qr', 'qrImage'));
}

public function status(JadwalApel $jadwal)
{
    $qr = QrPresensi::where('jadwal_apel_id', $jadwal->id)
        ->where('aktif', true)
        ->first();

    if (!$qr) {
        return response()->json([
            'success' => false,
        ]);
    }

    $builder = new Builder(
        writer: new PngWriter(),
        data: route('qr.scan', $qr->token),
        size: 300,
        margin: 10
    );

    $result = $builder->build();

    return response()->json([
        'success' => true,
        'qr_id' => $qr->id,
        'qr_image' => base64_encode($result->getString()),
    ]);
}
    public function scan($token)
{
    $qr = QrPresensi::where('token', $token)
        ->where('aktif', true)
        ->first();

    if (!$qr) {
        return view('pegawai.presensi-gagal', [
            'pesan' => 'QR Code sudah tidak berlaku.'
        ]);
    }

    return view('pegawai.scan-presensi', compact('qr'));
}

public function process(Request $request, $token)
{
    $request->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    return DB::transaction(function () use ($request, $token) {

        $qr = QrPresensi::where('token', $token)
            ->where('aktif', true)
            ->lockForUpdate()
            ->first();

        if (!$qr) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code sudah tidak berlaku.'
            ], 400);
        }

        $jadwal = JadwalApel::find($qr->jadwal_apel_id);

        $sekarang = now();

        $mulai = \Carbon\Carbon::parse(
            $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_mulai
        );

        $selesai = \Carbon\Carbon::parse(
            $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_selesai
        );

        if ($sekarang->lt($mulai) || $sekarang->gt($selesai)) {
            return response()->json([
                'success' => false,
                'message' => 'Presensi belum tersedia atau waktu presensi sudah berakhir.'
            ], 400);
        }

        $lokasi = PengaturanLokasi::first();

        $earthRadius = 6371000;

        $dLat = deg2rad($request->latitude - $lokasi->latitude);
        $dLon = deg2rad($request->longitude - $lokasi->longitude);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lokasi->latitude))
            * cos(deg2rad($request->latitude))
            * sin($dLon / 2) ** 2;

        $distance = 2 * $earthRadius * asin(sqrt($a));

        if ($distance > $lokasi->radius) {
            return response()->json([
                'success' => false,
                'message' => 'Anda berada di luar lokasi presensi.'
            ], 400);
        }

        if (Presensi::where('user_id', Auth::id())
            ->where('jadwal_apel_id', $qr->jadwal_apel_id)
            ->exists()) {

            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan presensi.'
            ], 400);
        }

        Presensi::create([
            'user_id' => Auth::id(),
            'jadwal_apel_id' => $qr->jadwal_apel_id,
            'tanggal_presensi' => now()->toDateString(),
            'jam_presensi' => now()->toTimeString(),
            'lokasi' => 'Dalam radius presensi',
            'status' => 'hadir',
        ]);

        // Nonaktifkan QR yang berhasil digunakan
$qr->update([
    'aktif' => false,
]);

// Pastikan tidak ada QR aktif lain untuk jadwal ini
QrPresensi::where('jadwal_apel_id', $qr->jadwal_apel_id)
    ->where('aktif', true)
    ->update([
        'aktif' => false,
    ]);

// Buat QR baru untuk pegawai berikutnya
$qrBaru = QrPresensi::create([
    'jadwal_apel_id' => $qr->jadwal_apel_id,
    'token' => Str::random(64),
    'aktif' => true,
]);

return response()->json([
    'success' => true,
    'message' => 'Presensi Anda Berhasil!',
    'jam' => now()->format('H:i'),
    'qr_id' => $qrBaru->id,
]);
    });
}
}