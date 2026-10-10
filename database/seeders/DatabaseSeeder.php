<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
            VipPackageSeeder::class,
            StoreSeeder::class,
            ProductSeeder::class,
            BannerSeeder::class,
            CouponSeeder::class,
            OrderSeeder::class,        // tạo orders (có thể có vài review)
            ReviewSeeder::class,       // <-- THÊM: tạo 250 reviews riêng
            MiscSeeder::class,
        ]);
    }
}