<?php

namespace Database\Seeders;

use App\Models\VipPackage;
use Illuminate\Database\Seeder;

class VipPackageSeeder extends Seeder
{
    public function run(): void
    {
        // Dùng delete() thay vì truncate()
        VipPackage::query()->delete();

        // Tạo gói 30 ngày
        VipPackage::create([
            'name' => 'Gói VIP 30 ngày',
            'description' => 'Trải nghiệm VIP trong 30 ngày',
            'price' => 100000,
            'duration_days' => 30,
            'boost_products_limit' => 5,
            'featured_products_limit' => 2,
            'status' => 'active',
        ]);

        // Tạo gói 90 ngày
        VipPackage::create([
            'name' => 'Gói VIP 90 ngày',
            'description' => 'VIP 3 tháng - Tiết kiệm 20%',
            'price' => 250000,
            'duration_days' => 90,
            'boost_products_limit' => 20,
            'featured_products_limit' => 10,
            'status' => 'active',
        ]);

        // Tạo gói 365 ngày
        VipPackage::create([
            'name' => 'Gói VIP 365 ngày',
            'description' => 'VIP 1 năm - Tiết kiệm 40%',
            'price' => 800000,
            'duration_days' => 365,
            'boost_products_limit' => 100,
            'featured_products_limit' => 50,
            'status' => 'active',
        ]);

        echo "Đã tạo 3 gói VIP thành công!\n";
    }
}