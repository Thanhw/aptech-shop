<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC: ai cũng xem được, không cần đăng nhập
|--------------------------------------------------------------------------
*/
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| USER: cần đăng nhập (JWT qua cookie) — đăng/sửa/xóa sản phẩm của CHÍNH MÌNH
| Dùng middleware 'jwt.web' (tự viết) thay vì 'auth:api' mặc định.
|--------------------------------------------------------------------------
*/
Route::middleware('jwt.web')->group(function () {
    Route::get('/my-products', [ProductController::class, 'myProducts'])->name('products.my');
    Route::get('/products-create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN: cần đăng nhập + role = admin — quản lý user & MỌI sản phẩm
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['jwt.web', 'admin'])->group(function () {

    Route::get('/', function () {
        return redirect()->route('admin.users.index');
    })->name('dashboard');

    // Quản lý người dùng
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Quản lý TẤT CẢ sản phẩm (kể cả của người khác)
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{id}/approve', [AdminProductController::class, 'approve'])->name('products.approve');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');
});