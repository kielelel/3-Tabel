<?php

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\RekapController;

Route::resource('siswa', SiswaController::class);
Route::resource('kas', KasController::class);
Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');





