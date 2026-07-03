<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController; // <-- 1. PASTIKAN BARIS INI ADA DI ATAS
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    Route::resource('product', ProductController::class);
    
    
    Route::get('/product/cetak-pdf', [ProductController::class, 'cetakPdf'])->name('product.cetakPdf');
});
require __DIR__.'/auth.php';