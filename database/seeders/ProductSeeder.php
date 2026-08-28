<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo 1 user bán hàng mẫu (nếu chưa có ai trong bảng users thì tạo mới)
        $seller = User::first() ?? User::create([
            'name' => 'Người bán mẫu',
            'email' => 'seller@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'phone' => '0900000000',
            'address' => 'Hà Nội',
        ]);

        $categoryIds = DB::table('categories')->pluck('id', 'name');

        $products = [
            ['title' => 'iPhone 13 Pro Max 256GB cũ đẹp', 'category' => 'Điện thoại & Phụ kiện', 'price' => 15500000, 'condition' => 'used_good'],
            ['title' => 'Samsung Galaxy S22 Ultra', 'category' => 'Điện thoại & Phụ kiện', 'price' => 11200000, 'condition' => 'used_good'],
            ['title' => 'Laptop Dell XPS 13 i7', 'category' => 'Máy tính & Laptop', 'price' => 18900000, 'condition' => 'used_like_new'],
            ['title' => 'MacBook Air M1 2020 8GB/256GB', 'category' => 'Máy tính & Laptop', 'price' => 16500000, 'condition' => 'used_good'],
            ['title' => 'Áo khoác jean nam size L', 'category' => 'Thời trang Nam', 'price' => 180000, 'condition' => 'used_good'],
            ['title' => 'Giày sneaker nam Adidas', 'category' => 'Thời trang Nam', 'price' => 550000, 'condition' => 'used_like_new'],
            ['title' => 'Đầm dạ hội nữ size M', 'category' => 'Thời trang Nữ', 'price' => 320000, 'condition' => 'used_good'],
            ['title' => 'Túi xách nữ da thật', 'category' => 'Thời trang Nữ', 'price' => 750000, 'condition' => 'used_good'],
            ['title' => 'Xe đạp thể thao Giant', 'category' => 'Thể thao & Du lịch', 'price' => 2900000, 'condition' => 'used_good'],
            ['title' => 'Vali kéo du lịch 24 inch', 'category' => 'Gia dụng & Đời sống', 'price' => 450000, 'condition' => 'used_like_new'],
        ];

        foreach ($products as $p) {
            $categoryId = $categoryIds[$p['category']] ?? $categoryIds->first();

            Product::create([
                'user_id' => $seller->id,
                'category_id' => $categoryId,
                'title' => $p['title'],
                'slug' => Str::slug($p['title']) . '-' . Str::random(5),
                'description' => 'Sản phẩm ' . $p['title'] . ', tình trạng tốt, đã qua sử dụng, giao dịch trực tiếp hoặc ship toàn quốc.',
                'price' => $p['price'],
                'rent_price_per_day' => null,
                'listing_type' => 'sale',
                'condition' => $p['condition'],
                'status' => 'active',
                'views' => rand(0, 200),
            ]);
        }
    }
}