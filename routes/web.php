<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\TamuController;

Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);

Route::get('/formTamu', [TamuController::class, 'formTamu']);
Route::post('/simpanTamu', [TamuController::class, 'simpanTamu']);
Route::get('/daftar-Tamu', [TamuController::class, 'daftarTamu']);