<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

Route::get('/', fn () => redirect()->route('kasir.index'));

Route::resource('products', ProductController::class)->except(['show']);

Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');

Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
Route::get('/transaksi/{transaction}/struk', [KasirController::class, 'struk'])->name('kasir.struk');
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

