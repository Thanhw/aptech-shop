<?php

use App\Http\Controllers\Web\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Routes (KHÔNG cần đăng nhập)
|--------------------------------------------------------------------------
*/

// Hiển thị form đăng nhập
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Xử lý đăng nhập
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Hiển thị form đăng ký
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// Xử lý đăng ký
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Đăng xuất - KHÔNG cần middleware
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');