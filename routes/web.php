<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;

Route::redirect('/', '/barang');
Route::resource('barang', BarangController::class)->only(['index', 'create', 'store', 'destroy']);
Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store']);