<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;

Route::redirect('/', '/barang');
Route::resource('barang', BarangController::class)->only(['index', 'create', 'store', 'destroy']);
Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store']);
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');