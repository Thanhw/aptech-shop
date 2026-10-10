<?php

use Illuminate\Support\Facades\Route;


// ==================== PUBLIC (không cần đăng nhập) ====================
require __DIR__.'/web/public.php';

// ==================== AUTH ====================
require __DIR__.'/web/auth.php';

// ==================== USER (cần đăng nhập) ====================
require __DIR__.'/web/user.php';

// ==================== BUYER (cần đăng nhập) ====================
require __DIR__.'/web/buyer.php';

// ==================== SELLER (cần đăng nhập + seller) ====================
require __DIR__.'/web/seller.php';

// ==================== ADMIN (cần đăng nhập + admin) ====================
require __DIR__.'/web/admin.php';


require __DIR__.'/web/moderator.php';