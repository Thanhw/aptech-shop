<?php

use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\WishlistController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\PaymentController;
use App\Http\Controllers\Web\VipController;
use App\Http\Controllers\Web\BuyerDashboardController;  // ← THÊM IMPORT
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Buyer Routes (Người mua)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // ==================== DASHBOARD ====================
    Route::get('/buyer/dashboard', [BuyerDashboardController::class, 'index'])->name('buyer.dashboard');  // ← THÊM ROUTE NÀY

    // ==================== CART ====================
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');

    // ==================== CHECKOUT ====================
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    // Route::post('/checkout/selected', [CheckoutController::class, 'selectItems'])->name('checkout.selected');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

    // ==================== ORDERS ====================
    Route::get('/orders', [OrderController::class, 'myOrders'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');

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
