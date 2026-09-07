<?php

use Illuminate\Support\Facades\Route;

// Public routes
require __DIR__.'/web/public.php';

// Auth routes
require __DIR__.'/web/auth.php';

// User routes
require __DIR__.'/web/user.php';

// Buyer routes
require __DIR__.'/web/buyer.php';

// Seller routes
require __DIR__.'/web/seller.php';

// Admin routes
require __DIR__.'/web/admin.php';