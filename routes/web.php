<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController; // Tetap dipertahankan

// Rute Home: Memanggil method 'home' di BlogController
Route::get('/', [BlogController::class, 'home'])->name('home');

// Rute About: Memanggil method 'about' di BlogController
Route::get('/about', [BlogController::class, 'about'])->name('about');
