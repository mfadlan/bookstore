<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Halaman utama langsung ke dashboard (harus login)
Route::get('/', [HomeController::class, 'index'])->middleware('auth');

// Route bawaan Laravel auth (login, register, dll)
Auth::routes();

// Route ke /home
Route::get('/home', [HomeController::class, 'index'])->name('home');