<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDatabase extends Seeder
{
    public function run(): void
    {
        // ==================== USERS ====================
        
        // Admin
        $admin = User::create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'phone' => '0901234567',
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $admin->wallet()->create(['balance' => 0, 'status' => 'active']);

        // Sellers
        $sellers = [];
        $sellerNames = [
            ['username' => 'seller1', 'email' => 'seller1@example.com', 'phone' => '0912345678'],
            ['username' => 'seller2', 'email' => 'seller2@example.com', 'phone' => '0923456789'],
            ['username' => 'seller3', 'email' => 'seller3@example.com', 'phone' => '0934567890'],
        ];

        foreach ($sellerNames as $sellerData) {
            $seller = User::create([
                'username' => $sellerData['username'],
                'email' => $sellerData['email'],
                'password' => Hash::make('password123'),
                'phone' => $sellerData['phone'],
                'role' => 'user',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);
            
            // Tạo wallet
            $seller->wallet()->create(['balance' => 1000000, 'status' => 'active']);
            
            // Tạo seller profile
            $seller->sellerProfile()->create([
                'shop_name' => 'Shop ' . $sellerData['username'],
                'bio' => 'Chuyên bán đồ cũ giá tốt',
                'seller_status' => 'active',
                'verified_at' => now(),
            ]);
            
            // Tạo store
            $seller->store()->create([
                'name' => 'Cửa hàng ' . $sellerData['username'],
                'slug' => 'store-' . $sellerData['username'],
                'description' => 'Cửa hàng uy tín',
                'status' => 'active',
            ]);
            
            $sellers[] = $seller;
        }

        // Buyer
        $buyer = User::create([
            'username' => 'buyer1',
            'email' => 'buyer1@example.com',
            'password' => Hash::make('password123'),
            'phone' => '0945678901',
            'role' => 'user',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $buyer->wallet()->create(['balance' => 5000000, 'status' => 'active']);

        // ==================== CATEGORIES ====================
        
        $categoriesData = [
            ['name' => 'Điện thoại', 'slug' => 'dien-thoai', 'description' => 'Điện thoại cũ, mới', 'sort_order' => 1],
            ['name' => 'Laptop', 'slug' => 'laptop', 'description' => 'Laptop cũ, mới', 'sort_order' => 2],
            ['name' => 'Đồ gia dụng', 'slug' => 'do-gia-dung', 'description' => 'Đồ gia dụng các loại', 'sort_order' => 3],
            ['name' => 'Nội thất', 'slug' => 'noi-that', 'description' => 'Bàn ghế, tủ, giường', 'sort_order' => 4],
            ['name' => 'Thời trang', 'slug' => 'thoi-trang', 'description' => 'Quần áo, giày dép', 'sort_order' => 5],
            ['name' => 'Xe cộ', 'slug' => 'xe-co', 'description' => 'Xe máy, xe đạp', 'sort_order' => 6],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[] = Category::create($catData);
        }

        // ==================== PRODUCTS ====================
        
        $productsData = [
            [
                'title' => 'iPhone 12 Pro Max 256GB',
                'price' => 15900000,
                'original_price' => 18900000,
                'condition_type' => 'used_good',
                'category_id' => 1,
                'seller_index' => 0,
                'location_province' => 'Hà Nội',
                'location_district' => 'Cầu Giấy',
                'is_boosted' => true,
            ],
            [
                'title' => 'Samsung Galaxy S21 Ultra',
                'price' => 12900000,
                'original_price' => 15900000,
                'condition_type' => 'used_good',
                'category_id' => 1,
                'seller_index' => 1,
                'location_province' => 'TP.HCM',
                'location_district' => 'Quận 1',
                'is_boosted' => true,
            ],
            [
                'title' => 'MacBook Pro 2020 M1',
                'price' => 22500000,
                'original_price' => 28900000,
                'condition_type' => 'like_new',
                'category_id' => 2,
                'seller_index' => 0,
                'location_province' => 'Hà Nội',
                'location_district' => 'Đống Đa',
                'is_boosted' => false,
            ],
            [
                'title' => 'Dell XPS 13 9310',
                'price' => 18500000,
                'original_price' => 24000000,
                'condition_type' => 'like_new',
                'category_id' => 2,
                'seller_index' => 2,
                'location_province' => 'Đà Nẵng',
                'location_district' => 'Hải Châu',
                'is_boosted' => false,
            ],
            [
                'title' => 'Máy giặt LG 9kg',
                'price' => 4500000,
                'original_price' => 7500000,
                'condition_type' => 'used_good',
                'category_id' => 3,
                'seller_index' => 1,
                'location_province' => 'TP.HCM',
                'location_district' => 'Bình Thạnh',
                'is_boosted' => false,
            ],
            [
                'title' => 'Tủ lạnh Samsung 500L',
                'price' => 6800000,
                'original_price' => 12000000,
                'condition_type' => 'used_fair',
                'category_id' => 3,
                'seller_index' => 0,
                'location_province' => 'Hà Nội',
                'location_district' => 'Thanh Xuân',
                'is_boosted' => false,
            ],
            [
                'title' => 'Sofa góc cao cấp',
                'price' => 5500000,
                'original_price' => 9000000,
                'condition_type' => 'used_good',
                'category_id' => 4,
                'seller_index' => 2,
                'location_province' => 'Đà Nẵng',
                'location_district' => 'Sơn Trà',
                'is_boosted' => false,
            ],
            [
                'title' => 'Bàn làm việc gỗ tự nhiên',
                'price' => 1800000,
                'original_price' => 3500000,
                'condition_type' => 'used_fair',
                'category_id' => 4,
                'seller_index' => 1,
                'location_province' => 'TP.HCM',
                'location_district' => 'Gò Vấp',
                'is_boosted' => false,
            ],
            [
                'title' => 'Áo khoác denim Levi\'s',
                'price' => 450000,
                'original_price' => 1200000,
                'condition_type' => 'used_good',
                'category_id' => 5,
                'seller_index' => 0,
                'location_province' => 'Hà Nội',
                'location_district' => 'Hoàn Kiếm',
                'is_boosted' => false,
            ],
            [
                'title' => 'Giày Nike Air Force 1',
                'price' => 850000,
                'original_price' => 2500000,
                'condition_type' => 'like_new',
                'category_id' => 5,
                'seller_index' => 2,
                'location_province' => 'Đà Nẵng',
                'location_district' => 'Ngũ Hành Sơn',
                'is_boosted' => false,
            ],
            [
                'title' => 'Xe máy Honda Vision 2021',
                'price' => 32000000,
                'original_price' => 38000000,
                'condition_type' => 'used_good',
                'category_id' => 6,
                'seller_index' => 1,
                'location_province' => 'TP.HCM',
                'location_district' => 'Quận 7',
                'is_boosted' => true,
            ],
            [
                'title' => 'Xe đạp thể thao Giant',
                'price' => 4500000,
                'original_price' => 8000000,
                'condition_type' => 'used_fair',
                'category_id' => 6,
                'seller_index' => 0,
                'location_province' => 'Hà Nội',
                'location_district' => 'Tây Hồ',
                'is_boosted' => false,
            ],
        ];

        foreach ($productsData as $productData) {
            $seller = $sellers[$productData['seller_index']];
            $store = $seller->store;
            $category = $categories[$productData['category_id'] - 1];
            
            $product = Product::create([
                'seller_id' => $seller->id,
                'store_id' => $store->id,
                'category_id' => $category->id,
                'title' => $productData['title'],
                'slug' => Str::slug($productData['title']) . '-' . Str::random(5),
                'description' => 'Sản phẩm ' . $productData['title'] . ' còn hoạt động tốt, nguyên bản, chưa qua sửa chữa.',
                'price' => $productData['price'],
                'original_price' => $productData['original_price'],
                'condition_type' => $productData['condition_type'],
                'listing_type' => 'fixed_price',
                'quantity' => 1,
                'location_province' => $productData['location_province'],
                'location_district' => $productData['location_district'],
                'location_ward' => 'Phường trung tâm',
                'status' => 'active',  // ✅ Sửa từ 'published' thành 'active'
                'views' => rand(10, 500),
                'is_boosted' => $productData['is_boosted'],
                'boosted_until' => $productData['is_boosted'] ? now()->addDays(7) : null,
                'published_at' => now(),  // Vẫn giữ published_at vì sản phẩm đang active
            ]);
            
            // Tạo 3 ảnh placeholder
            for ($i = 1; $i <= 3; $i++) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => 'https://via.placeholder.com/400x400?text=' . urlencode(Str::limit($productData['title'], 15)),
                    'alt_text' => $productData['title'] . ' - Ảnh ' . $i,
                    'sort_order' => $i - 1,
                    'is_primary' => $i === 1,
                ]);
            }
        }

        $this->command->info('Seed data created successfully!');
        $this->command->info('Admin: admin@example.com / password123');
        $this->command->info('Seller: seller1@example.com / password123');
        $this->command->info('Buyer: buyer1@example.com / password123');
    }
}