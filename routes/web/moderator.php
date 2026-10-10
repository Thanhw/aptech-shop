<?php

use App\Http\Controllers\Moderator\DashboardController;
use App\Http\Controllers\Moderator\ProductController;
use App\Http\Controllers\Moderator\ReportController;
use App\Http\Controllers\Moderator\ReviewController;
use App\Http\Controllers\Moderator\SellerController;
use Illuminate\Support\Facades\Route;

Route::prefix('moderator')->name('moderator.')->middleware(['auth', 'moderator'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::patch('/products/{product}/approve', [ProductController::class, 'approve'])->name('products.approve');
    Route::patch('/products/{product}/reject', [ProductController::class, 'reject'])->name('products.reject');
    Route::patch('/products/{product}/hide', [ProductController::class, 'hide'])->name('products.hide');
    Route::patch('/products/{product}/restore', [ProductController::class, 'restore'])->name('products.restore');
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
    Route::patch('/reports/{report}/reviewing', [ReportController::class, 'markReviewing'])->name('reports.reviewing');
    Route::patch('/reports/{report}/resolve', [ReportController::class, 'resolve'])->name('reports.resolve');
    Route::patch('/reports/{report}/reject', [ReportController::class, 'reject'])->name('reports.reject');

    // Reviews
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/hide', [ReviewController::class, 'hide'])->name('reviews.hide');
    Route::patch('/reviews/{review}/publish', [ReviewController::class, 'publish'])->name('reviews.publish');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Sellers
    Route::get('/sellers', [SellerController::class, 'index'])->name('sellers.index');
    Route::get('/sellers/{seller}', [SellerController::class, 'show'])->name('sellers.show');
    Route::patch('/sellers/{seller}/approve', [SellerController::class, 'approve'])->name('sellers.approve');
    Route::patch('/sellers/{seller}/reject', [SellerController::class, 'reject'])->name('sellers.reject');
    Route::patch('/sellers/{seller}/suspend', [SellerController::class, 'suspend'])->name('sellers.suspend');       // ← THÊM
    Route::patch('/sellers/{seller}/unsuspend', [SellerController::class, 'unsuspend'])->name('sellers.unsuspend'); // ← THÊM
});
