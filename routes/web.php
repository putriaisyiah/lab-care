<?php

use App\Http\Controllers\PenggunaDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\JadwalPemeliharaanController;
use App\Http\Controllers\DetailPemeliharaanController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\TeknisiController;

// HALAMAN LANDING
Route::view('/', 'landing')->name('landing');

// AUTENTIKASI
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('role:Admin,Teknisi,Pengguna,Kepala Lab')
    ->name('logout');

// DASHBOARD ADMIN
Route::middleware('role:Admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('perangkat', PerangkatController::class);

    Route::resource('laporan', LaporanKerusakanController::class)
        ->only(['index', 'create', 'store']);

    // Admin mengelola jadwal. Tidak membuka route show yang belum diperlukan.
    Route::resource('jadwal', JadwalPemeliharaanController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['jadwal' => 'id']);

    Route::get('/teknisi', [TeknisiController::class, 'index'])->name('teknisi.index');
});

// DASHBOARD TEKNISI
Route::middleware('role:Teknisi')->group(function () {
    Route::get('/teknisi/dashboard', function () {
        return redirect()->route('teknisi.jadwal.index');
    })->name('teknisi.dashboard');

    Route::get('/teknisi/jadwal', [DetailPemeliharaanController::class, 'index'])
        ->name('teknisi.jadwal.index');
    Route::get('/teknisi/jadwal/{id}', [DetailPemeliharaanController::class, 'show'])
        ->name('teknisi.jadwal.show');
    Route::put('/teknisi/jadwal/{id}', [DetailPemeliharaanController::class, 'update'])
        ->name('teknisi.jadwal.update');
});

// DASHBOARD PENGGUNA
Route::middleware('role:Pengguna')->group(function () {
    Route::get('/pengguna/dashboard', [PenggunaDashboardController::class, 'index'])
        ->name('pengguna.dashboard');
});

// DASHBOARD KEPALA LAB
Route::middleware('role:Kepala Lab')->group(function () {
    Route::view('/kepala/dashboard', 'kepala.dashboard')->name('kepala.dashboard');
});
