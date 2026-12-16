<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JadwalApelController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\QrPresensiController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/jadwal', [JadwalApelController::class, 'adminIndex'])
            ->name('admin.jadwal.index');

        Route::get('/jadwal/create', [JadwalApelController::class, 'create'])
            ->name('admin.jadwal.create');

        Route::post('/jadwal', [JadwalApelController::class, 'store'])
            ->name('admin.jadwal.store');

        Route::get('/jadwal/{jadwal}/edit', [JadwalApelController::class, 'edit'])
            ->name('admin.jadwal.edit');

        Route::put('/jadwal/{jadwal}', [JadwalApelController::class, 'update'])
            ->name('admin.jadwal.update');

        Route::delete('/jadwal/{jadwal}', [JadwalApelController::class, 'destroy'])
            ->name('admin.jadwal.destroy');

        Route::get('/pegawai', [PegawaiController::class, 'index'])
            ->name('admin.pegawai.index');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('admin.laporan.index');

        Route::get('/laporan/hari-ini', [LaporanController::class, 'hariIni'])
            ->name('admin.laporan.hari-ini');

        Route::get('/admins', [AdminManagementController::class, 'index'])
            ->name('admin.admins.index');

        Route::get('/admins/create', [AdminManagementController::class, 'create'])
            ->name('admin.admins.create');

        Route::post('/admins', [AdminManagementController::class, 'store'])
            ->name('admin.admins.store');
            });

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/register', [AuthController::class, 'register']);
// Reset password
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [
        PasswordResetLinkController::class,
        'create'
    ])->name('password.request');

    Route::post('/forgot-password', [
        PasswordResetLinkController::class,
        'store'
    ])->name('password.email');

    Route::get('/reset-password/{token}', [
        NewPasswordController::class,
        'create'
    ])->name('password.reset');

    Route::post('/reset-password', [
        NewPasswordController::class,
        'store'
    ])->name('password.update');
});

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

Route::get('/pegawai/dashboard', function () {
    $user = auth()->user();
    $hariIni = today();
    $sekarang = now();

    $presensiHariIni = \App\Models\Presensi::where('user_id', $user->id)
        ->whereDate('tanggal_presensi', $hariIni)
        ->with('jadwalApel')
        ->latest('jam_presensi')
        ->first();

    $jadwalHariIni = \App\Models\JadwalApel::whereDate('tanggal', $hariIni)
        ->orderBy('jam_mulai')
        ->get();

    $jadwalAktif = $jadwalHariIni->first(function ($jadwal) use ($sekarang) {
        $mulai = \Carbon\Carbon::parse(
            $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_mulai
        );

        $selesai = \Carbon\Carbon::parse(
            $jadwal->tanggal->format('Y-m-d') . ' ' . $jadwal->jam_selesai
        );

        return $sekarang->gte($mulai) && $sekarang->lte($selesai);
    });

    return view('pegawai.dashboard', compact(
        'presensiHariIni',
        'jadwalHariIni',
        'jadwalAktif'
    ));
})->middleware('auth')->name('pegawai.dashboard');

Route::get('/pegawai/profil', [ProfileController::class, 'index'])
    ->middleware('auth')
    ->name('pegawai.profil');

Route::put('/pegawai/profil', [ProfileController::class, 'update'])
    ->middleware('auth')
    ->name('pegawai.profil.update');

Route::post('/pegawai/profil/foto', [ProfileController::class, 'updatePhoto'])
    ->middleware('auth')
    ->name('pegawai.profil.foto');

Route::get('/pegawai/jadwal', [JadwalApelController::class, 'index'])
    ->middleware('auth')
    ->name('pegawai.jadwal');

Route::get('/pegawai/riwayat-presensi', [PresensiController::class, 'riwayat'])
    ->middleware('auth')
    ->name('pegawai.riwayat');

Route::get('/pegawai/presensi', [PresensiController::class, 'index'])
    ->middleware('auth')
    ->name('pegawai.presensi');

Route::get('/pegawai/presensi/berhasil', function () {
    return view('pegawai.presensi-berhasil');})
    ->middleware('auth')             
    ->name('pegawai.presensi.berhasil');


Route::post(
    '/pegawai/konfirmasi-kehadiran',
    [\App\Http\Controllers\PresensiController::class, 'simpanKonfirmasi']
)->middleware('auth')->name('pegawai.konfirmasi');

Route::get('/scan/{token}', [QrPresensiController::class, 'scan'])
    ->middleware('auth')
    ->name('qr.scan');

Route::post('/scan/{token}/process', [QrPresensiController::class, 'process'])
    ->middleware('auth')
    ->name('qr.process');

Route::get('/admin/jadwal/{jadwal}/qr', [QrPresensiController::class, 'generate'])
    ->middleware(['auth', 'admin'])
    ->name('admin.qr.generate');

Route::get('/admin/jadwal/{jadwal}/qr/status', [QrPresensiController::class, 'status'])
    ->middleware(['auth', 'admin'])
    ->name('admin.qr.status');
    
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');