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
        // Lấy danh mục
        $categories = DB::table('categories')->get();

        if ($categories->isEmpty()) {
            $this->command->error('Chưa có danh mục. Hãy chạy CategorySeeder trước.');
            return;
        }

        // Tạo người bán mẫu nếu chưa có
        $seller = User::first();

        if (!$seller) {
            $seller = User::create([
                'name' => 'Người bán mẫu',
                'email' => 'seller@example.com',
                'password' => Hash::make('password123'),
                'role' => 'seller',
                'phone' => '0900000000',
                'address' => 'Hà Nội',
            ]);
        }

        // Các thành phố
        $cities = [
            'Hà Nội',
            'TP. Hồ Chí Minh',
            'Đà Nẵng',
            'Hải Phòng',
            'Cần Thơ',
            'Bình Dương',
            'Đồng Nai',
            'Nha Trang',
            'Huế',
            'Quảng Ninh',
        ];

        // Tên sản phẩm mẫu
        $productNames = [
            'iPhone 11 64GB',
            'iPhone 12 128GB',
            'iPhone 13 128GB',
            'iPhone 13 Pro Max',
            'iPhone 14 Pro Max',
            'iPhone 15 Pro Max',
            'Samsung Galaxy S21',
            'Samsung Galaxy S22 Ultra',
            'Samsung Galaxy S23 Ultra',
            'Samsung Galaxy S24 Ultra',
            'Xiaomi Redmi Note 13',
            'OPPO Reno 10',

            'Laptop Dell XPS 13',
            'Laptop Dell Inspiron 15',
            'Laptop HP Pavilion',
            'Laptop Lenovo ThinkPad',
            'MacBook Air M1 2020',
            'MacBook Air M2',
            'MacBook Pro M2 2022',
            'Laptop Asus Vivobook',

            'Áo khoác jean nam',
            'Áo hoodie nam',
            'Áo thun nam',
            'Quần jean nam',
            'Giày sneaker nam Adidas',
            'Giày Nike Air Force',

            'Đầm nữ thời trang',
            'Áo sơ mi nữ',
            'Túi xách nữ da thật',
            'Balo thời trang',

            'Xe đạp thể thao Giant',
            'Xe đạp địa hình',
            'Vali kéo du lịch 24 inch',
            'Máy ảnh Canon EOS',
            'Máy ảnh Sony Alpha',
            'Tai nghe Bluetooth',
            'Loa Bluetooth JBL',

            'Bàn làm việc gỗ',
            'Ghế văn phòng',
            'Tủ quần áo',
            'Sofa phòng khách',
        ];

        // Tìm ID danh mục theo tên
        $categoryIds = [];

        foreach ($categories as $category) {
            $categoryIds[$category->name] = $category->id;
        }

        // Tạo 500 sản phẩm
        for ($i = 1; $i <= 500; $i++) {

            $name = $productNames[array_rand($productNames)];

            // =========================
            // XÁC ĐỊNH DANH MỤC
            // =========================

            if (Str::contains($name, [
                'iPhone',
                'Samsung',
                'Xiaomi',
                'OPPO',
                'Tai nghe',
                'Loa Bluetooth',
                'Máy ảnh'
            ])) {

                $categoryName = 'Điện thoại & Phụ kiện';

            } elseif (Str::contains($name, [
                'Laptop',
                'MacBook'
            ])) {

                $categoryName = 'Máy tính & Laptop';

            } elseif (Str::contains($name, [
                'Áo khoác jean nam',
                'Áo hoodie nam',
                'Áo thun nam',
                'Quần jean nam',
                'Giày sneaker nam Adidas',
                'Giày Nike Air Force'
            ])) {

                $categoryName = 'Thời trang Nam';

            } elseif (Str::contains($name, [
                'Đầm nữ',
                'Áo sơ mi nữ',
                'Túi xách nữ'
            ])) {

                $categoryName = 'Thời trang Nữ';

            } elseif (Str::contains($name, [
                'Xe đạp',
                'Vali',
            ])) {

                $categoryName = 'Thể thao & Du lịch';

            } elseif (Str::contains($name, [
                'Bàn làm việc',
                'Ghế văn phòng',
                'Tủ quần áo',
                'Sofa phòng khách',
                'Balo thời trang'
            ])) {

                $categoryName = 'Gia dụng & Đời sống';

            } else {

                // Nếu không xác định được thì bỏ qua sản phẩm
                continue;
            }

            // Kiểm tra danh mục có tồn tại không
            if (!isset($categoryIds[$categoryName])) {
                $this->command->warn(
                    "Không tìm thấy danh mục: {$categoryName}"
                );
                continue;
            }

            $categoryId = $categoryIds[$categoryName];

            // =========================
            // TÊN SẢN PHẨM
            // =========================

            $title = $name . ' #' . ($i + 112);

            // =========================
            // GIÁ
            // =========================

            $price = rand(2, 300) * 100000;

            // Thời trang
            if (Str::contains($name, [
                'Áo',
                'Quần',
                'Giày',
                'Đầm',
                'Túi',
                'Balo'
            ])) {
                $price = rand(2, 20) * 100000;
            }

            // Điện thoại
            if (Str::contains($name, [
                'iPhone',
                'Samsung',
                'Xiaomi',
                'OPPO'
            ])) {
                $price = rand(50, 180) * 100000;
            }

            // Laptop
            if (Str::contains($name, [
                'Laptop',
                'MacBook'
            ])) {
                $price = rand(80, 300) * 100000;
            }

            // Máy ảnh
            if (Str::contains($name, 'Máy ảnh')) {
                $price = rand(30, 150) * 100000;
            }

            // =========================
            // CHO THUÊ
            // =========================

            $isRent = rand(1, 10) <= 2;

            // =========================
            // TIN ƯU TIÊN
            // =========================

            $isBoosted = rand(1, 10) === 1;

            // =========================
            // TẠO SẢN PHẨM
            // =========================

            Product::create([
                'user_id' => $seller->id,

                // QUAN TRỌNG:
                // Danh mục được xác định theo tên sản phẩm
                'category_id' => $categoryId,

                'title' => $title,

                'slug' => Str::slug($title) . '-' . Str::random(6),

                'description' =>
                    'Sản phẩm ' . $name .
                    ', tình trạng tốt, hình thức đẹp. ' .
                    'Có thể giao hàng toàn quốc. ' .
                    'Người mua có thể liên hệ để xem sản phẩm.',

                'price' => $price,

                'rent_price_per_day' => $isRent
                    ? rand(1, 20) * 100000
                    : null,

                'listing_type' => $isRent
                    ? 'rent'
                    : 'sale',

                'condition' => collect([
                    'used_good',
                    'used_like_new',
                    'new',
                ])->random(),

                'status' => 'active',

                'views' => rand(0, 5000),

                'city' => $cities[array_rand($cities)],

                'is_boosted' => $isBoosted,

                'boosted_until' => $isBoosted
                    ? now()->addDays(rand(1, 30))
                    : null,
            ]);
        }

        $this->command->info('Đã tạo thành công 500 sản phẩm!');
    }
}