<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman login menjadi tampilan awal
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login.form');

// Route login
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Dashboard (hanya bisa diakses user login)
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

