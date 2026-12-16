
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\JadwalPemeliharaanController;
use App\Http\Controllers\DetailPemeliharaanController;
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


// Logout semua role
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('role:Admin,Teknisi,Pengguna,Kepala Lab')
    ->name('logout');


// ==================================================
// DASHBOARD DAN PENGELOLAAN ADMIN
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

    // Rekapitulasi Laporan Admin
    Route::get('/admin/laporan', [LaporanController::class, 'index'])
        ->name('admin.laporan');

    // Jadwal Pemeliharaan Admin
    Route::resource('jadwal', JadwalPemeliharaanController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['jadwal' => 'id']);

    // Data Teknisi
    Route::get('/teknisi', [TeknisiController::class, 'index'])
        ->name('teknisi.index');

});


// ==================================================
// DASHBOARD, RIWAYAT, DAN JADWAL TEKNISI
// ==================================================

Route::middleware('role:Teknisi')->group(function () {

    // Dashboard Teknisi
    Route::get('/teknisi/dashboard', [TeknisiDashboardController::class, 'index'])
        ->name('teknisi.dashboard');

    // Riwayat Perbaikan
    Route::get('/teknisi/riwayat-perbaikan', [RiwayatPerbaikanController::class, 'index'])
        ->name('teknisi.riwayat-perbaikan');

    // Jadwal Pemeliharaan Teknisi
    Route::get('/teknisi/jadwal', [DetailPemeliharaanController::class, 'index'])
        ->name('teknisi.jadwal.index');

    Route::get('/teknisi/jadwal/{id}', [DetailPemeliharaanController::class, 'show'])
        ->name('teknisi.jadwal.show');

    Route::put('/teknisi/jadwal/{id}', [DetailPemeliharaanController::class, 'update'])
        ->name('teknisi.jadwal.update');

});


// ==================================================
// DASHBOARD DAN SOLUSI PENGGUNA
// ==================================================

Route::middleware('role:Pengguna')->group(function () {

    // Dashboard Pengguna
    Route::get('/pengguna/dashboard', [PenggunaDashboardController::class, 'index'])
        ->name('pengguna.dashboard');

    // Membuat Laporan Kerusakan oleh Pengguna
    Route::get('/pengguna/laporan/create', [LaporanKerusakanController::class, 'userCreate'])
        ->name('pengguna.laporan.create');

    Route::post('/pengguna/laporan', [LaporanKerusakanController::class, 'userStore'])
        ->name('pengguna.laporan.store');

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
