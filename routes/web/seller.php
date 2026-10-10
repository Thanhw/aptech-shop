<?php

use App\Http\Controllers\Web\MessageController;
use App\Http\Controllers\Web\SellerController;
use App\Http\Controllers\Web\SellerProfileController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\ProductImageController;
use App\Http\Controllers\Web\ProductVariantController;
use App\Http\Controllers\Web\ProductPromotionController;
use App\Http\Controllers\Web\ShipmentController;
use App\Http\Controllers\Web\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Seller Routes (Người bán)
|--------------------------------------------------------------------------
*/

// ==================== ĐĂNG KÝ SELLER (chỉ cần auth) ====================
Route::middleware('auth')->group(function () {
    Route::get('/seller/profile', [SellerProfileController::class, 'show'])->name('seller.profile');
    Route::get('/seller/profile/create', [SellerProfileController::class, 'create'])->name('seller.profile.create');
    Route::post('/seller/profile', [SellerProfileController::class, 'store'])->name('seller.profile.store');
    Route::put('/seller/profile', [SellerProfileController::class, 'update'])->name('seller.profile.update');
});

// ==================== SELLER ROUTES (cần auth + seller) ====================
Route::middleware(['auth', 'seller'])->group(function () {

    // ==================== DASHBOARD ====================
    Route::get('/seller/dashboard', [SellerController::class, 'dashboard'])->name('seller.dashboard');

    // ==================== STORE ====================
    Route::get('/seller/store/create', [SellerController::class, 'createStore'])->name('seller.store.create');
    Route::post('/seller/store', [SellerController::class, 'storeStore'])->name('seller.store.store');
    Route::get('/seller/store/edit', [SellerController::class, 'editStore'])->name('seller.store.edit');       // ← THÊM
    Route::put('/seller/store', [SellerController::class, 'updateStore'])->name('seller.store.update');        // ← THÊM
    Route::delete('/seller/store/banner', [SellerController::class, 'deleteBanner'])->name('seller.store.banner.delete');  // ← THÊM
    Route::delete('/seller/store/logo', [SellerController::class, 'deleteLogo'])->name('seller.store.logo.delete');        // ← THÊM


    // ==================== PRODUCTS ====================
    Route::get('/seller/products', [ProductController::class, 'myProducts'])->name('seller.products.index');
    Route::get('/seller/products/create', [ProductController::class, 'create'])->name('seller.products.create');
    Route::post('/seller/products', [ProductController::class, 'store'])->name('seller.products.store');
    Route::get('/seller/products/{product}/edit', [ProductController::class, 'edit'])->name('seller.products.edit');
    Route::put('/seller/products/{product}', [ProductController::class, 'update'])->name('seller.products.update');
    Route::delete('/seller/products/{product}', [ProductController::class, 'destroy'])->name('seller.products.destroy');

    // ==================== PRODUCT IMAGES ====================
    Route::get('/seller/products/{product}/images', [ProductImageController::class, 'index'])->name('seller.products.images.index');
    Route::post('/seller/products/{product}/images', [ProductImageController::class, 'store'])->name('seller.products.images.store');
    Route::patch('/seller/products/{product}/images/{image}/primary', [ProductImageController::class, 'setPrimary'])->name('seller.products.images.primary');
    Route::delete('/seller/products/{product}/images/{image}', [ProductImageController::class, 'destroy'])->name('seller.products.images.destroy');

    // ==================== PRODUCT VARIANTS ====================
    Route::get('/seller/products/{product}/variants', [ProductVariantController::class, 'index'])->name('seller.products.variants.index');
    Route::get('/seller/products/{product}/variants/create', [ProductVariantController::class, 'create'])->name('seller.products.variants.create');
    Route::post('/seller/products/{product}/variants', [ProductVariantController::class, 'store'])->name('seller.products.variants.store');
    Route::get('/seller/products/{product}/variants/{variant}/edit', [ProductVariantController::class, 'edit'])->name('seller.products.variants.edit');
    Route::put('/seller/products/{product}/variants/{variant}', [ProductVariantController::class, 'update'])->name('seller.products.variants.update');
    Route::delete('/seller/products/{product}/variants/{variant}', [ProductVariantController::class, 'destroy'])->name('seller.products.variants.destroy');

    // ==================== SELLER ORDERS ====================
    Route::get('/seller/orders', [OrderController::class, 'sellerOrders'])->name('seller.orders.index');
    Route::get('/seller/orders/{sellerOrder}', [OrderController::class, 'showSellerOrder'])->name('seller.orders.show');
    Route::patch('/seller/orders/{sellerOrder}/status', [OrderController::class, 'updateStatus'])->name('seller.orders.status');

    // ==================== SHIPMENTS ====================
    Route::get('/seller/orders/{sellerOrder}/shipment/create', [ShipmentController::class, 'create'])->name('seller.shipments.create');
    Route::post('/seller/orders/{sellerOrder}/shipment', [ShipmentController::class, 'store'])->name('seller.shipments.store');
    Route::put('/seller/shipments/{shipment}', [ShipmentController::class, 'update'])->name('seller.shipments.update');

    // ==================== PROMOTIONS ====================
    Route::get('/seller/promotions', [ProductPromotionController::class, 'index'])->name('seller.promotions.index');
    Route::get('/seller/promotions/create', [ProductPromotionController::class, 'create'])->name('seller.promotions.create');
    Route::post('/seller/promotions', [ProductPromotionController::class, 'store'])->name('seller.promotions.store');

    // ==================== WALLET ====================
    Route::get('/seller/wallet', [SellerController::class, 'wallet'])->name('seller.wallet');

    // ==================== CUSTOMERS ====================
    Route::get('/seller/customers', [SellerController::class, 'customers'])->name('seller.customers');

    // ==================== SELLER MESSAGES ====================
    Route::get('/seller/messages/start/{buyer}', [MessageController::class, 'startWithBuyer'])
        ->name('seller.messages.start');
});
