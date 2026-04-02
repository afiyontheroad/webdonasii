<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonasiController;
{
    Route::get('/', [DonasiController::class, 'index'])->name('home');
    Route::get('/baru', [DonasiController::class, 'create'])->name('create');
    Route::post('/simpan', [DonasiController::class, 'store'])->name('store');
    Route::get('/riwayat', [DonasiController::class, 'daftarDonasi'])->name('history');
};
