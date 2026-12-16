
<?php


use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanKerusakanController;

Route::get('/teknisi', [TeknisiController::class, 'index'])
    ->name('teknisi.index');

// Halaman landing
Route::view('/', 'landing')->name('landing');

// Halaman dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Halaman login
Route::view('/login', 'auth.login')->name('login');

// CRUD perangkat
Route::resource('perangkat', PerangkatController::class);

Route::resource('laporan', LaporanKerusakanController::class)
    ->only(['index', 'create', 'store']);
