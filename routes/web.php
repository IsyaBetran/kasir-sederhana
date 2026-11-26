<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasirController;

Route::get('/', [KasirController::class, 'index'])->name('kasir.index');
Route::post('/tambah/{produk}', [KasirController::class, 'tambah'])->name('kasir.tambah');
Route::delete('/hapus/{id}', [KasirController::class, 'hapus'])->name('kasir.hapus');
Route::post('/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');
Route::get('/struk/{transaksi}', [KasirController::class, 'struk'])->name('kasir.struk');
Route::get('/riwayat', [KasirController::class, 'riwayat'])->name('kasir.riwayat');