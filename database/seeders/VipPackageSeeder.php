<?php

namespace Database\Seeders;

use App\Models\VipPackage;
use Illuminate\Database\Seeder;

class VipPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            ['Basic', 99000, 30, 5, 2],
            ['Pro', 299000, 30, 20, 10],
            ['Premium', 599000, 30, 50, 30],
            ['Ultra', 999000, 90, 200, 100],
        ];

        foreach ($packages as [$name, $price, $days, $boost, $featured]) {
            VipPackage::create([
                'name' => $name,
                'description' => "Gói VIP $name - boost $boost sản phẩm",
                'price' => $price,
                'duration_days' => $days,
                'boost_products_limit' => $boost,
                'featured_products_limit' => $featured,
                'status' => 'active',
            ]);
        }
        $this->command->info('✓ VIP packages: 4');
    }
}