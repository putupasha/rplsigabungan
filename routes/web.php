<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

// Rute Home: Memanggil method 'home' di BlogController
Route::get('/', [BlogController::class, 'home'])->name('home');

// Rute About: Memanggil method 'about' di BlogController
Route::get('/about', [BlogController::class, 'about'])->name('about');

// Rute Search: Memanggil method 'search' di BlogController
Route::get('/search', [BlogController::class, 'search'])->name('search');
