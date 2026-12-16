
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\TeknisiDashboardController;
use App\Http\Controllers\PenggunaDashboardController;
use App\Http\Controllers\SolusiPanduanController;
use App\Http\Controllers\RiwayatPerbaikanController;
use App\Http\Controllers\HasilPemeliharaanController;


// ==================================================
// HALAMAN LANDING
// ==================================================

Route::view('/', 'landing')->name('landing');


// ==================================================
// AUTENTIKASI
// ==================================================

// Menampilkan halaman login
Route::get('/login', function (Request $request) {

    $pengguna = $request->session()->get('pengguna');

    // Jika belum login, tampilkan halaman login
    if (!$pengguna) {
        return view('auth.login');
    }

    // Jika sudah login, arahkan sesuai peran
    switch (trim($pengguna['peran'] ?? '')) {

        case 'Admin':
            return redirect()->route('dashboard');

        case 'Teknisi':
            return redirect()->route('teknisi.dashboard');

        case 'Pengguna':
            return redirect()->route('pengguna.dashboard');

        case 'Kepala Lab':
            return redirect()->route('kepala.dashboard');

        default:
            // Jika peran tidak dikenali, hapus session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
    }

})->name('login');


// Memproses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// Logout semua peran
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('role:Admin,Teknisi,Pengguna,Kepala Lab')
    ->name('logout');


// ==================================================
// DASHBOARD ADMIN
// ==================================================

Route::middleware('role:Admin')->group(function () {

    // Dashboard Admin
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


// ==================================================
// DASHBOARD DAN RIWAYAT TEKNISI
// ==================================================

Route::middleware('role:Teknisi')->group(function () {

    // Dashboard Teknisi
    Route::get('/teknisi/dashboard', [TeknisiDashboardController::class, 'index'])
        ->name('teknisi.dashboard');

    // Riwayat Perbaikan Teknisi
    Route::get('/teknisi/riwayat-perbaikan', [RiwayatPerbaikanController::class, 'index'])
        ->name('teknisi.riwayat-perbaikan');

});


// ==================================================
// DASHBOARD DAN SOLUSI PENGGUNA
// ==================================================

Route::middleware('role:Pengguna')->group(function () {

    // Dashboard Pengguna
    Route::get('/pengguna/dashboard', [PenggunaDashboardController::class, 'index'])
        ->name('pengguna.dashboard');

    // Solusi dan Panduan
    Route::get('/pengguna/solusi-panduan', [SolusiPanduanController::class, 'index'])
        ->name('pengguna.solusi-panduan');

});


// ==================================================
// DASHBOARD DAN HASIL PEMELIHARAAN KEPALA LAB
// ==================================================

Route::middleware('role:Kepala Lab')->group(function () {

    // Dashboard Kepala Lab
    Route::view('/kepala/dashboard', 'kepala.dashboard')
        ->name('kepala.dashboard');

    // Hasil Pemeliharaan
    Route::get('/kepala/hasil-pemeliharaan', [HasilPemeliharaanController::class, 'index'])
        ->name('kepala.hasil-pemeliharaan');

});
