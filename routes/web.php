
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

// LANDING
Route::view('/', 'landing')->name('landing');

// LOGIN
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

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('role:Admin,Teknisi,Pengguna,Kepala Lab')
    ->name('logout');

// ADMIN
Route::middleware('role:Admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('perangkat', PerangkatController::class);

    Route::resource('laporan', LaporanKerusakanController::class)
        ->only(['index', 'create', 'store']);

    // Halaman laporan admin
    Route::get('/admin/laporan', [LaporanController::class, 'index'])
        ->name('admin.laporan');

    // Penugasan dan pembaruan teknisi pada laporan
    Route::post('/admin/laporan/{id}/tugaskan', [LaporanController::class, 'tugaskan'])
        ->name('admin.laporan.tugaskan');

    Route::get('/teknisi', [TeknisiController::class, 'index'])
        ->name('teknisi.index');

    Route::resource('jadwal', JadwalPemeliharaanController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['jadwal' => 'id']);
});

// TEKNISI
Route::middleware('role:Teknisi')->group(function () {

    Route::get('/teknisi/dashboard', [TeknisiDashboardController::class, 'index'])
        ->name('teknisi.dashboard');

    // Tugas perbaikan
    Route::get('/teknisi/daftar-tugas', [DaftarTugasPerbaikanController::class, 'index'])
        ->name('teknisi.daftar-tugas');

    Route::get('/teknisi/daftar-tugas/{id}', [DetailTugasPerbaikanController::class, 'show'])
        ->name('teknisi.tugas.show');

    Route::put('/teknisi/daftar-tugas/{id}', [DetailTugasPerbaikanController::class, 'update'])
        ->name('teknisi.tugas.update');

    Route::get('/teknisi/riwayat-perbaikan', [RiwayatPerbaikanController::class, 'index'])
        ->name('teknisi.riwayat-perbaikan');

    // Jadwal pemeliharaan dan checklist
    Route::get('/teknisi/jadwal', [DetailPemeliharaanController::class, 'index'])
        ->name('teknisi.jadwal.index');

    Route::get('/teknisi/jadwal/{id}', [DetailPemeliharaanController::class, 'show'])
        ->name('teknisi.jadwal.show');

    Route::put('/teknisi/jadwal/{id}', [DetailPemeliharaanController::class, 'update'])
        ->name('teknisi.jadwal.update');
});

// PENGGUNA
Route::middleware('role:Pengguna')->group(function () {

    Route::get('/pengguna/dashboard', [PenggunaDashboardController::class, 'index'])
        ->name('pengguna.dashboard');

    Route::get('/pengguna/laporan/create', [LaporanKerusakanController::class, 'userCreate'])
        ->name('pengguna.laporan.create');

    Route::post('/pengguna/laporan', [LaporanKerusakanController::class, 'userStore'])
        ->name('pengguna.laporan.store');

    Route::get('/pengguna/solusi-panduan', [SolusiPanduanController::class, 'index'])
        ->name('pengguna.solusi-panduan');
});

// KEPALA LAB
Route::middleware('role:Kepala Lab')->group(function () {

    Route::get('/kepala/dashboard', [KepalaLabController::class, 'dashboard'])
        ->name('kepala.dashboard');

    Route::get('/kepala/jadwal-pemeliharaan', [KepalaLabController::class, 'jadwal'])
        ->name('kepala.jadwal');

    Route::get('/kepala/jadwal-pemeliharaan/{id}', [KepalaLabController::class, 'detailJadwal'])
        ->name('kepala.jadwal.show');

    Route::get('/kepala/detail-pemeriksaan/{id}', [KepalaLabController::class, 'detailPemeriksaan'])
        ->name('kepala.pemeriksaan.show');

    Route::get('/kepala/hasil-pemeliharaan', [HasilPemeliharaanController::class, 'index'])
        ->name('kepala.hasil-pemeliharaan');
});
