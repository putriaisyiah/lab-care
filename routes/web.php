<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\DaftarTugasPerbaikanController;
use App\Http\Controllers\TeknisiDashboardController;
use App\Http\Controllers\JadwalPemeliharaanController;
use App\Http\Controllers\DetailPemeliharaanController;
use App\Http\Controllers\DetailTugasPerbaikanController;
use App\Http\Controllers\RiwayatPerbaikanController;
use App\Http\Controllers\PenggunaDashboardController;
use App\Http\Controllers\SolusiPanduanController;
use App\Http\Controllers\HasilPemeliharaanController;
use App\Http\Controllers\KepalaLabController;

// ===============================
// HALAMAN LANDING
// ===============================
Route::view('/', 'landing')->name('landing');

// ===============================
// AUTENTIKASI
// ===============================

// Pengalihan halaman login berdasarkan peran
Route::get('/login', function (Request $request) {

    $pengguna = $request->session()->get('pengguna');

    if (!$pengguna) {
        return view('auth.login');
    }

    switch (strtolower(trim($pengguna['peran'] ?? ''))) {
        case 'admin':
            return redirect()->route('dashboard');

        case 'teknisi':
            return redirect()->route('teknisi.dashboard');

        case 'pengguna':
            return redirect()->route('pengguna.dashboard');

        case 'kepala lab':
        case 'kepala laboratorium':
            return redirect()->route('kepala.dashboard');

        default:
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
    }

})->name('login');

// Memproses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('role:Admin,Teknisi,Pengguna,Kepala Lab')
    ->name('logout');

// ===============================
// DASHBOARD ADMIN
// ===============================
Route::middleware('role:Admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Perangkat
    Route::resource('perangkat', PerangkatController::class);

    // Laporan Kerusakan Admin
    Route::resource('laporan', LaporanKerusakanController::class)
        ->only(['index', 'create', 'store']);

    // Rekapitulasi Laporan Admin
    Route::get('/admin/laporan', [LaporanController::class, 'index'])
        ->name('admin.laporan');

    // Data Teknisi
    Route::get('/teknisi', [TeknisiController::class, 'index'])
        ->name('teknisi.index');

    // CRUD Jadwal Pemeliharaan Admin
    Route::resource('jadwal', JadwalPemeliharaanController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['jadwal' => 'id']);
});

// ===============================
// DASHBOARD TEKNISI
// ===============================
Route::middleware('role:Teknisi')->group(function () {

    // Dashboard Teknisi
    Route::get('/teknisi/dashboard', [TeknisiDashboardController::class, 'index'])
        ->name('teknisi.dashboard');

    // Daftar Tugas Perbaikan
    Route::get('/teknisi/daftar-tugas', [DaftarTugasPerbaikanController::class, 'index'])
        ->name('teknisi.daftar-tugas');

    // Detail Tugas Perbaikan
    Route::get('/teknisi/daftar-tugas/{id}', [DetailTugasPerbaikanController::class, 'show'])
        ->name('teknisi.tugas.show');

    // Update Tindakan Perbaikan
    Route::put('/teknisi/daftar-tugas/{id}', [DetailTugasPerbaikanController::class, 'update'])
        ->name('teknisi.tugas.update');

    // Riwayat Perbaikan
    Route::get('/teknisi/riwayat-perbaikan', [RiwayatPerbaikanController::class, 'index'])
        ->name('teknisi.riwayat-perbaikan');

    // Jadwal Pemeliharaan Teknisi
    Route::get('/teknisi/jadwal', [JadwalPemeliharaanController::class, 'teknisi'])
        ->name('teknisi.jadwal.index');
});

// ===============================
// DASHBOARD PENGGUNA
// ===============================
Route::middleware('role:Pengguna')->group(function () {

    Route::get('/pengguna/dashboard', [PenggunaDashboardController::class, 'index'])
        ->name('pengguna.dashboard');

    // Membuat Laporan Kerusakan
    Route::get('/pengguna/laporan/create', [LaporanKerusakanController::class, 'userCreate'])
        ->name('pengguna.laporan.create');

    Route::post('/pengguna/laporan', [LaporanKerusakanController::class, 'userStore'])
        ->name('pengguna.laporan.store');

    // Solusi dan Panduan
    Route::get('/pengguna/solusi-panduan', [SolusiPanduanController::class, 'index'])
        ->name('pengguna.solusi-panduan');
});

// ===============================
// DASHBOARD KEPALA LAB
// ===============================
Route::middleware('role:Kepala Lab')->group(function () {

    // 1. Dashboard Kepala Laboratorium
    Route::get('/kepala/dashboard', [KepalaLabController::class, 'dashboard'])
        ->name('kepala.dashboard');

    // 2. Daftar Jadwal Pemeliharaan
    Route::get('/kepala/jadwal-pemeliharaan', [KepalaLabController::class, 'jadwal'])
        ->name('kepala.jadwal');

    // 3. Detail Jadwal Pemeliharaan
    Route::get('/kepala/jadwal-pemeliharaan/{id}', [KepalaLabController::class, 'detailJadwal'])
        ->name('kepala.jadwal.show');

    // 4. Detail Pemeriksaan
    Route::get('/kepala/detail-pemeriksaan/{id}', [KepalaLabController::class, 'detailPemeriksaan'])
        ->name('kepala.pemeriksaan.show');

    // 5. Hasil Pemeliharaan
    Route::get('/kepala/hasil-pemeliharaan', [HasilPemeliharaanController::class, 'index'])
        ->name('kepala.hasil-pemeliharaan');
});
