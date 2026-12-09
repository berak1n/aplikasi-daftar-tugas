<?php

use App\Http\Controllers\AutentikasiController;
use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung diarahkan ke daftar tugas
Route::get('/', fn () => redirect('/daftar-tugas'));

// Khusus pengunjung yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AutentikasiController::class, 'halamanDaftar']);
    Route::post('/daftar', [AutentikasiController::class, 'prosesDaftar']);
    Route::get('/masuk', [AutentikasiController::class, 'halamanMasuk'])->name('login');
    Route::post('/masuk', [AutentikasiController::class, 'prosesMasuk']);
});

// Khusus pengguna yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AutentikasiController::class, 'keluar']);

    Route::get('/daftar-tugas', [TugasController::class, 'tampilkanSemua']);
    Route::post('/daftar-tugas', [TugasController::class, 'simpanBaru']);
    Route::get('/daftar-tugas/{tugas}/edit', [TugasController::class, 'halamanEdit']);
    Route::put('/daftar-tugas/{tugas}', [TugasController::class, 'simpanEdit']);
    Route::patch('/daftar-tugas/{tugas}', [TugasController::class, 'ubahStatus']);
    Route::delete('/daftar-tugas/{tugas}', [TugasController::class, 'hapus']);
});