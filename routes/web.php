<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminBarangController;

// Redirect root ke login admin
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest Routes (Form Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
});

// Authenticated Admin Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    
    Route::get('/admin', [AdminBarangController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/barang', [AdminBarangController::class, 'store'])->name('admin.barang.store');
    Route::put('/admin/barang/{id}', [AdminBarangController::class, 'update'])->name('admin.barang.update');
    Route::delete('/admin/barang/{id}', [AdminBarangController::class, 'destroy'])->name('admin.barang.destroy');
});
