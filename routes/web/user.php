<?php

use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\UserAddressController;
use App\Http\Controllers\Web\UserBankAccountController;
use App\Http\Controllers\Web\WalletController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\MessageController;
use App\Http\Controllers\Web\ReviewController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\StoreFollowController;
use App\Http\Controllers\Web\CouponController;
use App\Http\Controllers\Web\RefundController;
use App\Http\Controllers\Web\SearchHistoryController;
use App\Http\Controllers\Web\NotificationSettingController;
use App\Http\Controllers\Web\DisputeController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    // ==================== PROFILE ====================
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
    Route::post('/profile/become-seller', [ProfileController::class, 'becomeSeller'])->name('profile.become-seller');

    // ==================== ADDRESSES ====================
    Route::get('/addresses', [UserAddressController::class, 'index'])->name('addresses.index');
    Route::get('/addresses/create', [UserAddressController::class, 'create'])->name('addresses.create');
    Route::post('/addresses', [UserAddressController::class, 'store'])->name('addresses.store');
    Route::get('/addresses/{address}/edit', [UserAddressController::class, 'edit'])->name('addresses.edit');
    Route::put('/addresses/{address}', [UserAddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [UserAddressController::class, 'destroy'])->name('addresses.destroy');
    Route::patch('/addresses/{address}/default', [UserAddressController::class, 'setDefault'])->name('addresses.default');

    // ==================== BANK ACCOUNTS ====================
    Route::get('/bank-accounts', [UserBankAccountController::class, 'index'])->name('bank-accounts.index');
    Route::get('/bank-accounts/create', [UserBankAccountController::class, 'create'])->name('bank-accounts.create');
    Route::post('/bank-accounts', [UserBankAccountController::class, 'store'])->name('bank-accounts.store');
    Route::get('/bank-accounts/{bankAccount}/edit', [UserBankAccountController::class, 'edit'])->name('bank-accounts.edit');
    Route::put('/bank-accounts/{bankAccount}', [UserBankAccountController::class, 'update'])->name('bank-accounts.update');
    Route::delete('/bank-accounts/{bankAccount}', [UserBankAccountController::class, 'destroy'])->name('bank-accounts.destroy');
    Route::patch('/bank-accounts/{bankAccount}/default', [UserBankAccountController::class, 'setDefault'])->name('bank-accounts.default');

    // ==================== WALLET ====================
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/deposit', [WalletController::class, 'showDeposit'])->name('wallet.deposit.show');  // ← THÊM
    Route::post('/wallet/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit');
    Route::post('/wallet/withdraw', [WalletController::class, 'withdraw'])->name('wallet.withdraw');

    // ==================== NOTIFICATIONS ====================
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read.get');

    // ==================== MESSAGES ====================
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/start/{product}', [MessageController::class, 'startConversation'])->name('messages.start');

    // ==================== REVIEWS ====================
    Route::post('/reviews/{product}', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // ==================== REPORTS ====================
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    // ==================== STORE FOLLOWS ====================
    Route::get('/following', [StoreFollowController::class, 'index'])->name('store-follows.index');
    Route::post('/stores/{store}/follow', [StoreFollowController::class, 'store'])->name('stores.follow');
    Route::delete('/stores/{store}/unfollow', [StoreFollowController::class, 'destroy'])->name('stores.unfollow');

    // ==================== COUPONS ====================
    Route::post('/coupons/check', [CouponController::class, 'check'])->name('coupons.check');

    // ==================== REFUNDS ====================
    Route::get('/orders/{order}/refund', [RefundController::class, 'create'])->name('refunds.create');
    Route::post('/orders/{order}/refund', [RefundController::class, 'store'])->name('refunds.store');

    // ==================== SEARCH HISTORY ====================
    Route::get('/search-history', [SearchHistoryController::class, 'index'])->name('search-history.index');
    Route::delete('/search-history', [SearchHistoryController::class, 'clear'])->name('search-history.clear');

    // ==================== NOTIFICATION SETTINGS ====================
    Route::get('/notification-settings', [NotificationSettingController::class, 'index'])->name('notification-settings.index');
    Route::put('/notification-settings', [NotificationSettingController::class, 'update'])->name('notification-settings.update');

    // ==================== DISPUTES ====================
    Route::get('/disputes', [DisputeController::class, 'index'])->name('disputes.index');
    Route::get('/orders/{order}/dispute/create', [DisputeController::class, 'create'])->name('disputes.create');
    Route::post('/orders/{order}/dispute', [DisputeController::class, 'store'])->name('disputes.store');
    Route::get('/disputes/{dispute}', [DisputeController::class, 'show'])->name('disputes.show');
    Route::patch('/disputes/{dispute}/cancel', [DisputeController::class, 'cancel'])->name('disputes.cancel');

    // Store follows
    Route::get('/following', [StoreFollowController::class, 'index'])->name('store-follows.index');
    Route::post('/stores/{store}/follow', [StoreFollowController::class, 'store'])->name('stores.follow');
    Route::delete('/stores/{store}/unfollow', [StoreFollowController::class, 'destroy'])->name('stores.unfollow');
});
