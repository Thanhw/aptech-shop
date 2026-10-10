<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\VipPackageController;
use App\Http\Controllers\Admin\CashflowController;
use App\Http\Controllers\Admin\SellerProfileController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\DisputeController;
use App\Http\Controllers\Admin\BannerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| Tất cả routes đều có prefix: /admin
| Tất cả route names đều có prefix: admin.
| Middleware: auth + admin
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // ==================== DASHBOARD ====================
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ==================== USERS MANAGEMENT ====================
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
    Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::patch('/users/{user}/ban', [UserController::class, 'ban'])->name('users.ban');

    // ==================== PRODUCTS MANAGEMENT ====================
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('/products/{product}/approve', [ProductController::class, 'approve'])->name('products.approve');
    Route::patch('/products/{product}/reject', [ProductController::class, 'reject'])->name('products.reject');

    // ==================== CATEGORIES MANAGEMENT ====================
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // ==================== STORES MANAGEMENT ====================
    Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/{store}', [StoreController::class, 'show'])->name('stores.show');
    Route::put('/stores/{store}', [StoreController::class, 'update'])->name('stores.update');
    Route::delete('/stores/{store}', [StoreController::class, 'destroy'])->name('stores.destroy');
    Route::patch('/stores/{store}/suspend', [StoreController::class, 'suspend'])->name('stores.suspend');
    Route::patch('/stores/{store}/activate', [StoreController::class, 'activate'])->name('stores.activate');

    // ==================== ORDERS MANAGEMENT ====================
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/orders/{order}/refund', [OrderController::class, 'refund'])->name('orders.refund');

    // ==================== SELLERS MANAGEMENT ====================
    Route::get('/sellers', [SellerProfileController::class, 'index'])->name('sellers.index');
    Route::get('/sellers/{sellerProfile}', [SellerProfileController::class, 'show'])->name('sellers.show');
    Route::patch('/sellers/{sellerProfile}/approve', [SellerProfileController::class, 'approve'])->name('sellers.approve');
    Route::patch('/sellers/{sellerProfile}/reject', [SellerProfileController::class, 'reject'])->name('sellers.reject');
    Route::patch('/sellers/{sellerProfile}/suspend', [SellerProfileController::class, 'suspend'])->name('sellers.suspend');

    // ==================== REPORTS MANAGEMENT ====================
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
    Route::patch('/reports/{report}/resolve', [ReportController::class, 'resolve'])->name('reports.resolve');
    Route::patch('/reports/{report}/reject', [ReportController::class, 'reject'])->name('reports.reject');

    // ==================== VIP MANAGEMENT ====================
    Route::get('/vip', [VipPackageController::class, 'index'])->name('vip.index');
    Route::get('/vip/create', [VipPackageController::class, 'create'])->name('vip.create');
    Route::post('/vip', [VipPackageController::class, 'store'])->name('vip.store');
    Route::get('/vip/{vipPackage}/edit', [VipPackageController::class, 'edit'])->name('vip.edit');
    Route::put('/vip/{vipPackage}', [VipPackageController::class, 'update'])->name('vip.update');
    Route::delete('/vip/{vipPackage}', [VipPackageController::class, 'destroy'])->name('vip.destroy');
    Route::get('/vip/user-vips', [VipPackageController::class, 'userVips'])->name('vip.user-vips');

    // ==================== CASHFLOW ====================
    Route::get('/cashflow', [CashflowController::class, 'index'])->name('cashflow');

    // ==================== COUPONS ====================
    Route::resource('coupons', CouponController::class);

    // ==================== REFUNDS ====================
    Route::get('/refunds', [RefundController::class, 'index'])->name('refunds.index');
    Route::get('/refunds/{refund}', [RefundController::class, 'show'])->name('refunds.show');
    Route::patch('/refunds/{refund}/approve', [RefundController::class, 'approve'])->name('refunds.approve');
    Route::patch('/refunds/{refund}/reject', [RefundController::class, 'reject'])->name('refunds.reject');

    // ==================== DISPUTES ====================
    Route::get('/disputes', [DisputeController::class, 'index'])->name('disputes.index');
    Route::get('/disputes/{dispute}', [DisputeController::class, 'show'])->name('disputes.show');
    Route::patch('/disputes/{dispute}/resolve', [DisputeController::class, 'resolve'])->name('disputes.resolve');

    // ==================== BANNERS ====================
    Route::resource('banners', BannerController::class);
});