<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalApel;
use App\Models\Presensi;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJadwal = JadwalApel::count();

        // Total pegawai
        $totalPegawai = User::where('role', 'pegawai')->count();

        // =========================
        // PRESENSI HARI INI
        // =========================

        $presensiHariIniData = Presensi::whereDate(
            'tanggal_presensi',
            today()
        )->get();

        $presensiHariIni = $presensiHariIniData->count();

        $hadirHariIni = $presensiHariIniData
            ->where('status', 'hadir')
            ->count();

        $izinHariIni = $presensiHariIniData
            ->where('status', 'izin')
            ->count();

        $sakitHariIni = $presensiHariIniData
            ->where('status', 'sakit')
            ->count();

        $dinasLuarHariIni = $presensiHariIniData
            ->where('status', 'dinas_luar')
            ->count();

        $pegawaiSudahPresensi = $presensiHariIniData
            ->pluck('user_id')
            ->unique()
            ->count();

        $tanpaKeteranganHariIni = max(
            0,
            $totalPegawai - $pegawaiSudahPresensi
        );

        // =========================
        // STATISTIK MINGGUAN
        // =========================

        $awalMinggu = Carbon::now()->startOfWeek();
        $akhirMinggu = Carbon::now()->endOfWeek();

        $dataMingguan = Presensi::whereBetween('tanggal_presensi', [
            $awalMinggu->toDateString(),
            $akhirMinggu->toDateString(),
        ])
        ->get()
        ->groupBy(fn ($item) => strtolower($item->status))
        ->map(fn ($items) => $items->count());

        $statistikMingguan = [
        'hadir' => $dataMingguan->get('hadir', 0),
        'izin' => $dataMingguan->get('izin', 0),
        'sakit' => $dataMingguan->get('sakit', 0),
        'dinas_luar' => $dataMingguan->get('dinas_luar', 0),
        ];

        // =========================
        // APEL BERIKUTNYA
        // =========================

        $sekarang = now();

        $apelBerikutnya = JadwalApel::where(function ($query) use ($sekarang) {
            $query->whereDate('tanggal', '>', $sekarang->toDateString())
                ->orWhere(function ($query) use ($sekarang) {
                    $query->whereDate('tanggal', $sekarang->toDateString())
                        ->where('jam_mulai', '>=', $sekarang->format('H:i:s'));
                });
        })
        ->orderBy('tanggal')
        ->orderBy('jam_mulai')
        ->first();

        // =========================
        // AKTIVITAS TERBARU
        // =========================

        $aktivitasTerbaru = Presensi::with('user')
        ->whereDate('tanggal_presensi', today())
        ->latest('jam_presensi')
        ->get();

      return view('admin.dashboard', compact(
        'totalJadwal',
        'presensiHariIni',
        'totalPegawai',
        'hadirHariIni',
        'izinHariIni',
        'sakitHariIni',
        'dinasLuarHariIni',
        'tanpaKeteranganHariIni',
        'pegawaiSudahPresensi',
        'statistikMingguan',
        'apelBerikutnya',
        'aktivitasTerbaru'
    ));
    }
}