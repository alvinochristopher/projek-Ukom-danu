<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

// Resource route standar Laravel
Route::resource('buku', BukuController::class);


// 1. PERBAIKAN UTAMA: Ganti 'buku.index' menjadi 'index'
// Dan tambahkan ->name('buku.index') agar view-nya tidak error saat memanggil route ini
Route::get('/data_buku', [BukuController::class, 'index'])->name('buku.index');

// 2. Route lainnya sudah benar secara struktur, 
// tapi pastikan penulisan BukuController konsisten (huruf C kapital)
Route::get('/buku_create', [BukuController::class, 'create'])->name('buku.create');
Route::post('/simpan_buku', [BukuController::class, 'store'])->name('buku.store');
Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');