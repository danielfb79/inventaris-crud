<?php

use App\Http\Controllers\GedungController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RuanganController;

Route::get('products', [ProductController::class, 'index']);
Route::get('products/create', [ProductController::class, 'create']);
Route::post('products', [ProductController::class, 'store']);
Route::get('products/{id}/edit', [ProductController::class, 'edit']);
Route::put('products/{id}', [ProductController::class, 'update']);
Route::delete('products/{id}', [ProductController::class, 'destroy']);

Route::get('gedung', [GedungController::class, 'index'])->name('gedung.index');
Route::get('gedung/create', [GedungController::class, 'create'])->name('gedung.create');
Route::post('gedung/storeGedung', [GedungController::class, 'storeGedung'])->name('gedung.storeGedung');
Route::post('gedung', [GedungController::class, 'store'])->name('gedung.store');
Route::get('gedung/edit/{id}', [GedungController::class, 'edit'])->name('gedung.edit');
Route::put('gedung/{id}', [GedungController::class, 'update'])->name('gedung.update');
Route::delete('gedung/{id}', [GedungController::class, 'destroy'])->name('gedung.destroy');

Route::get('ruangan', action: [RuanganController::class, 'index'])->name('ruangan.index');
Route::get('ruangan/create', [RuanganController::class, 'create'])->name('ruangan.create');
Route::post('ruangan/storeRuangan',[RuanganController::class, 'storeRuangan'])->name('ruangan.storeRuangan');
Route::post('ruangan', action: [RuanganController::class, 'store'])->name('ruangan.store');
Route::get('ruangan/edit/{id_ruangan}', [RuanganController::class, 'edit'])->name('ruangan.detailEdit');
Route::put('ruangan/{id_ruangan}', [RuanganController::class, 'update'])->name('ruangan.update');
Route::delete('ruangan/{id}', [RuanganController::class, 'destroy'])->name('ruangan.destroy');

Route::get('bootstrap', function(){return view('testing.bootstrap');})->name('bootstrap.index');