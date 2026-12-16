<?php

use App\Http\Controllers\PenggunaDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\TeknisiController;

// ===============================
// HALAMAN LANDING
// ===============================
Route::view('/', 'landing')->name('landing');

// ===============================
// AUTENTIKASI
// ===============================

// Menampilkan halaman login
Route::view('/login', 'auth.login')->name('login');

// Memproses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Logout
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

    // Laporan Kerusakan
    Route::resource('laporan', LaporanKerusakanController::class)
        ->only(['index', 'create', 'store']);

    // Data Teknisi
    Route::get('/teknisi', [TeknisiController::class, 'index'])
        ->name('teknisi.index');
});

// ===============================
// DASHBOARD TEKNISI
// ===============================
Route::middleware('role:Teknisi')->group(function () {

    Route::view('/teknisi/dashboard', 'teknisi.dashboard')
        ->name('teknisi.dashboard');

});


// DASHBOARD PENGGUNA
Route::middleware('role:Pengguna')->group(function () {

    Route::get('/pengguna/dashboard', [PenggunaDashboardController::class, 'index'])
        ->name('pengguna.dashboard');

    // Buat laporan kerusakan oleh pengguna
    Route::get('/pengguna/laporan/create', [LaporanKerusakanController::class, 'userCreate'])
        ->name('pengguna.laporan.create');

    Route::post('/pengguna/laporan', [LaporanKerusakanController::class, 'userStore'])
        ->name('pengguna.laporan.store');

});


// ===============================
// DASHBOARD KEPALA LAB
// ===============================
Route::middleware('role:Kepala Lab')->group(function () {

    Route::view('/kepala/dashboard', 'kepala.dashboard')
        ->name('kepala.dashboard');

});
