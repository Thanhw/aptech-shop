<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $type = fake()->randomElement(['fixed', 'percentage']);
            Coupon::create([
                'code' => strtoupper(Str::random(8)),
                'name' => 'Mã giảm giá #' . ($i + 1),
                'description' => fake()->sentence(),
                'type' => $type,
                'value' => $type === 'fixed' ? rand(10000, 200000) : rand(5, 50),
                'min_order_amount' => rand(0, 500000),
                'max_discount' => $type === 'percentage' ? rand(50000, 500000) : null,
                'usage_limit' => rand(50, 1000),
                'usage_count' => rand(0, 50),
                'start_at' => now()->subDays(rand(0, 30)),
                'end_at' => now()->addDays(rand(1, 90)),
                'status' => 'active',
            ]);
        }
        $this->command->info('✓ Coupons: 20');
    }
}