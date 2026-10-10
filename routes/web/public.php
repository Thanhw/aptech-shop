<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\StoreController;
use App\Http\Controllers\Web\TagController;
use App\Http\Controllers\Web\PageController;  // ← THÊM
use App\Http\Controllers\Web\ProfileController;
use Illuminate\Support\Facades\Route;

// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');

// API gợi ý tìm kiếm
Route::get('/api/search-suggest', [HomeController::class, 'searchSuggest'])->name('api.search-suggest');

// Sản phẩm
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Danh mục
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// Cửa hàng
Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
Route::get('/stores/{store}', [StoreController::class, 'show'])->name('stores.show');

// Tags
Route::get('/tags/{tag}', [TagController::class, 'show'])->name('tags.show');

// ✅ PROFILE PUBLIC
Route::get('/user/{user}', [ProfileController::class, 'publicProfile'])->name('profile.public');

// ✅ TRANG TĨNH
Route::get('/support', [PageController::class, 'support'])->name('support');
Route::get('/guide', [PageController::class, 'guide'])->name('guide');              // ← THÊM
Route::get('/policy', [PageController::class, 'policy'])->name('policy');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');
