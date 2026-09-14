<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CashflowController as AdminCashflowController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VipController as AdminVipController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerCustomerController;
use App\Http\Controllers\SellerDashboardController;
use App\Http\Controllers\SellerWalletController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\VipController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| PUBLIC: ai cũng xem được, không cần đăng nhập
|--------------------------------------------------------------------------
*/

Route::get('/', [ProductController::class, 'index'])
    ->name('home');

Route::get('/search-suggestions', [ProductController::class, 'suggestions'])
    ->name('search.suggestions');
    Route::get('/priority-products', [ProductController::class, 'priorityProducts'])
    ->name('products.priority');

Route::get('/latest-products', [ProductController::class, 'latestProducts'])
    ->name('products.latest');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/shop/{user}', [ShopController::class, 'show'])->name('shop.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| USER: cần đăng nhập (JWT qua cookie)
|--------------------------------------------------------------------------
*/
Route::middleware('jwt.web')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/vip', [VipController::class, 'index'])
        ->name('vip.index');

    Route::post('/vip/trial', [VipController::class, 'trial'])
        ->name('vip.trial');

    Route::post('/vip/subscribe', [VipController::class, 'subscribe'])
        ->name('vip.subscribe');

    Route::post('/vip/payment', [VipController::class, 'processPayment'])
        ->name('vip.payment');

    Route::get('/my-products', [ProductController::class, 'myProducts'])->name('products.my');
    Route::get('/products-create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/seller/dashboard', [SellerDashboardController::class, 'index'])->name('seller.dashboard');
    Route::get('/seller/wallet', [SellerWalletController::class, 'index'])
        ->name('seller.wallet');

    Route::post('/seller/wallet/deposit', [SellerWalletController::class, 'deposit'])
        ->name('seller.wallet.deposit');

    Route::post('/seller/wallet/withdraw', [SellerWalletController::class, 'withdraw'])
        ->name('seller.wallet.withdraw');
    Route::get('/seller/customers', [SellerCustomerController::class, 'index'])->name('seller.customers');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');

    Route::get('/orders', [OrderController::class, 'myOrders'])->name('orders.index');
    Route::get('/buyer/dashboard', [BuyerDashboardController::class, 'index'])->name('buyer.dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN: cần đăng nhập + role = admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['jwt.web', 'admin'])->group(function () {

    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{id}/approve', [AdminProductController::class, 'approve'])->name('products.approve');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::get('/cashflow', [AdminCashflowController::class, 'index'])->name('cashflow');
    Route::get('/vip', [AdminVipController::class, 'index'])->name('vip');
});
