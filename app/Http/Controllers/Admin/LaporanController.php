<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        // Validasi bulan dan tahun
        $request->validate([
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|between:2020,2100',
        ]);

        $presensis = Presensi::with(['user', 'jadwalApel'])
            ->whereYear('tanggal_presensi', $tahun)
            ->whereMonth('tanggal_presensi', $bulan)
            ->orderBy('tanggal_presensi', 'desc')
            ->orderBy('jam_presensi', 'desc')
            ->get();

        // Rekap berdasarkan pegawai
        $rekap = $presensis
            ->filter(fn ($p) => $p->user !== null)
            ->groupBy('user_id')
            ->map(function ($data) {
                $pegawai = $data->first()->user;

                return [
                    'nama' => $pegawai->name,
                    'nip' => $pegawai->nip ?? '-',
                    'bidang' => $pegawai->bidang ?? '-',
                    'hadir' => $data->where('status', 'hadir')->count(),
                    'izin' => $data->where('status', 'izin')->count(),
                    'sakit' => $data->where('status', 'sakit')->count(),
                    'dinas_luar' => $data->where('status', 'dinas_luar')->count(),
                    'tidak_hadir' => $data->where('status', 'tidak hadir')->count(),
                    'total' => $data->count(),
                ];
            })
            ->sortBy('nama')
            ->values();

        $totalHadir = $presensis->where('status', 'hadir')->count();
        $totalIzin = $presensis->where('status', 'izin')->count();
        $totalSakit = $presensis->where('status', 'sakit')->count();
        $totalDinasLuar = $presensis->where('status', 'dinas_luar')->count();
        $totalTidakHadir = $presensis->where('status', 'tidak hadir')->count();

        return view('admin.laporan.index', compact(
            'presensis',
            'rekap',
            'bulan',
            'tahun',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalDinasLuar',
            'totalTidakHadir'
        ));
    }

    public function hariIni()
{
    $tanggal = today();

    // Ambil seluruh pegawai
    $pegawai = User::where('role', 'pegawai')
        ->orderBy('name')
        ->get();

    // Ambil presensi hari ini
    $presensiHariIni = Presensi::with(['user', 'jadwalApel'])
        ->whereDate('tanggal_presensi', $tanggal)
        ->get()
        ->groupBy('user_id');

    // Gabungkan data pegawai dengan presensinya
    $laporan = $pegawai->map(function ($pegawai) use ($presensiHariIni) {

        $presensi = $presensiHariIni->get($pegawai->id)?->sortByDesc('jam_presensi')->first();

        if (!$presensi) {
            $status = 'tanpa keterangan';
            $jam = '-';
            $keterangan = '-';
        } else {
            $status = strtolower($presensi->status);
            $jam = $presensi->jam_presensi ?? '-';
            $keterangan = $presensi->keterangan ?? '-';
        }

        return [
            'pegawai' => $pegawai,
            'presensi' => $presensi,
            'status' => $status,
            'jam' => $jam,
            'keterangan' => $keterangan,
        ];
    });

    // Rekap jumlah
    $totalPegawai = $pegawai->count();

    $totalHadir = $laporan->where('status', 'hadir')->count();
    $totalIzin = $laporan->where('status', 'izin')->count();
    $totalSakit = $laporan->where('status', 'sakit')->count();
    $totalDinasLuar = $laporan->where('status', 'dinas_luar')->count();
    $totalTanpaKeterangan = $laporan
        ->where('status', 'tanpa keterangan')
        ->count();

    return view('admin.laporan.hari-ini', compact(
        'tanggal',
        'laporan',
        'totalPegawai',
        'totalHadir',
        'totalIzin',
        'totalSakit',
        'totalDinasLuar',
        'totalTanpaKeterangan'
    ));
}
}