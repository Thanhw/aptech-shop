<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', fn() => 'TODO: Product::index')->name('products.index');
Route::get('/products/create', fn() => 'TODO: Product::create')->name('products.create');
Route::get('/profile', fn() => 'TODO: Profile::edit')->name('profile.edit');
Route::get('/orders', fn() => 'TODO: Order::index')->name('orders.index');
Route::get('/admin', fn() => 'TODO: Admin::dashboard')->name('admin.dashboard');

Route::get('/login', fn() => 'TODO: Login form')->name('login');
Route::get('/register', fn() => 'TODO: Register form')->name('register');
Route::post('/logout', fn() => redirect('/'))->name('logout');
