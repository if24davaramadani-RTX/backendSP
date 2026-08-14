<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/barangs/dashboard', [BarangController::class, 'dashboard']);
Route::apiResource('/barangs', BarangController::class);
