<?php

use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\WishlistController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\PaymentController;
use App\Http\Controllers\Web\VipController;
use App\Http\Controllers\Web\BuyerDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    // ==================== DASHBOARD ====================
    Route::get('/buyer/dashboard', [BuyerDashboardController::class, 'index'])->name('buyer.dashboard');

    // ==================== CART ====================
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    // ==================== CHECKOUT ====================
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

    // ==================== ORDERS ====================
    // Danh sách: hiện mỗi SellerOrder như 1 đơn
    Route::get('/orders', [OrderController::class, 'myOrders'])->name('orders.index');

    // Chi tiết: nhận SellerOrder (không phải Order)
    Route::get('/orders/{sellerOrder}', [OrderController::class, 'show'])->name('orders.show');

    // Cancel/Confirm: tác động lên 1 SellerOrder
    Route::patch('/orders/{sellerOrder}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/orders/{sellerOrder}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');

    // ==================== PAYMENTS ====================
    Route::get('/payments/{order}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{order}/process', [PaymentController::class, 'process'])->name('payments.process');

    // ==================== WISHLIST ====================
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // ==================== VIP ====================
    Route::get('/vip', [VipController::class, 'index'])->name('vip.index');
    Route::post('/vip/{vipPackage}/purchase', [VipController::class, 'purchase'])->name('vip.purchase');
});