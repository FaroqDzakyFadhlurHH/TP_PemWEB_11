
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Halaman form input
Route::get('/', [MahasiswaController::class, 'index'])
    ->name('mahasiswa.form');

// Proses penyimpanan data
Route::post('/simpan', [MahasiswaController::class, 'simpan'])
    ->name('mahasiswa.simpan');

// Halaman hasil data
Route::get('/hasil', [MahasiswaController::class, 'hasil'])
    ->name('mahasiswa.hasil');

// Menghapus session
Route::post('/reset', [MahasiswaController::class, 'reset'])
    ->name('mahasiswa.reset');
