<?php

namespace Database\Seeders;

use App\Models\NotificationSetting;
use App\Models\SellerProfile;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\UserBankAccount;
use App\Models\Wallet;
use Database\Seeders\Concerns\DownloadsImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    use DownloadsImages;

    public function run(): void
    {
        $password = Hash::make('12345678');

        // ===== ADMIN =====
        $adminAvatar = $this->downloadImage('avatars/admins', 'admin-1', 300, 300, 'Admin');
        $admin = User::create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => $password,
            'phone' => '0900000001',
            'avatar' => $adminAvatar,
            'role' => 'admin',
            'status' => 'active',
            'full_name' => 'System Administrator',
            'gender' => 'male',
            'date_of_birth' => '1990-01-01',
            'address' => '1 Admin Street, HCMC',
            'email_verified_at' => now(),
        ]);
        Wallet::create(['user_id' => $admin->id, 'balance' => 0]);
        NotificationSetting::create(['user_id' => $admin->id]);

        // ===== MODERATOR =====
        $modAvatar = $this->downloadImage('avatars/mods', 'mod-1', 300, 300, 'Mod');
        $mod = User::create([
            'username' => 'moderator',
            'email' => 'mod@example.com',
            'password' => $password,
            'phone' => '0900000002',
            'avatar' => $modAvatar,
            'role' => 'moderator',
            'status' => 'active',
            'full_name' => 'Moderator One',
            'email_verified_at' => now(),
        ]);
        Wallet::create(['user_id' => $mod->id]);
        NotificationSetting::create(['user_id' => $mod->id]);

        // ===== 20 SELLERS + 20 avatars + 20 shop avatars =====
        $sellerNames = [
            'TechWorld', 'GadgetHub', 'MobileZone', 'LaptopPro', 'AudioMax',
            'CameraKing', 'GameStore', 'HomeAppliances', 'FashionHub', 'SneakerShop',
            'BookCorner', 'ToyLand', 'SportCenter', 'BeautyBox', 'PetShop',
            'GreenGarden', 'AutoParts', 'BabyCare', 'JewelryBox', 'WatchStore',
        ];

        // Chuẩn bị specs tải song song
        $specs = [];
        foreach ($sellerNames as $i => $name) {
            $specs[] = [
                'dir' => 'avatars/sellers',
                'seed' => 'seller-' . ($i + 1),
                'w' => 300, 'h' => 300,
                'text' => $name,
            ];
            $specs[] = [
                'dir' => 'avatars/shops',
                'seed' => 'shop-' . ($i + 1),
                'w' => 400, 'h' => 400,
                'text' => $name . ' Shop',
            ];
        }

        $this->command->info('⬇ Đang tải 40 avatar cho sellers/shops...');
        $paths = $this->downloadImagesBatch($specs);

        foreach ($sellerNames as $i => $shopName) {
            $userAvatar = $paths[$i * 2];
            $shopAvatar = $paths[$i * 2 + 1];

            $u = User::create([
                'username' => 'seller' . ($i + 1),
                'email' => 'seller' . ($i + 1) . '@example.com',
                'password' => $password,
                'phone' => '091' . str_pad((string) $i, 7, '0', STR_PAD_LEFT),
                'avatar' => $userAvatar,
                'role' => 'user',
                'status' => 'active',
                'full_name' => $shopName . ' Owner',
                'email_verified_at' => now(),
            ]);
            Wallet::create(['user_id' => $u->id, 'balance' => rand(100000, 5000000)]);
            NotificationSetting::create(['user_id' => $u->id]);

            SellerProfile::create([
                'user_id' => $u->id,
                'shop_name' => $shopName,
                'bio' => fake()->paragraph(),
                'avatar' => $shopAvatar,   // <-- ẢNH THẬT cho profile
                'rating_avg' => fake()->randomFloat(2, 3.5, 5.0),
                'rating_count' => rand(10, 500),
                'total_sales' => rand(0, 1000),
                'seller_status' => 'active',
                'response_rate' => fake()->randomFloat(2, 70, 100),
                'response_time_minutes' => rand(5, 120),
                'shipping_time_days' => rand(1, 5),
                'verified_at' => now(),
            ]);
        }

        // ===== 40 BUYERS + avatar =====
        $specs = [];
        for ($i = 1; $i <= 40; $i++) {
            $specs[] = [
                'dir' => 'avatars/buyers',
                'seed' => 'buyer-' . $i,
                'w' => 300, 'h' => 300,
                'text' => 'Buyer ' . $i,
            ];
        }
        $this->command->info('⬇ Đang tải 40 avatar cho buyers...');
        $buyerPaths = $this->downloadImagesBatch($specs);

        for ($i = 1; $i <= 40; $i++) {
            $u = User::create([
                'username' => 'buyer' . $i,
                'email' => 'buyer' . $i . '@example.com',
                'password' => $password,
                'phone' => '092' . str_pad((string) $i, 7, '0', STR_PAD_LEFT),
                'avatar' => $buyerPaths[$i - 1],   // <-- ẢNH THẬT
                'role' => 'user',
                'status' => 'active',
                'full_name' => fake()->name(),
                'gender' => fake()->randomElement(['male', 'female', 'other']),
                'date_of_birth' => fake()->date(),
                'address' => fake()->address(),
                'email_verified_at' => now(),
            ]);
            Wallet::create(['user_id' => $u->id, 'balance' => rand(0, 2000000)]);
            NotificationSetting::create(['user_id' => $u->id]);

            for ($j = 0; $j < rand(1, 3); $j++) {
                UserAddress::create([
                    'user_id' => $u->id,
                    'receiver_name' => fake()->name(),
                    'phone' => '09' . rand(10000000, 99999999),
                    'province' => fake()->randomElement(['Hà Nội', 'TP.HCM', 'Đà Nẵng', 'Cần Thơ']),
                    'district' => 'Quận ' . rand(1, 12),
                    'ward' => 'Phường ' . rand(1, 20),
                    'address_detail' => fake()->streetAddress(),
                    'is_default' => $j === 0,
                ]);
            }

            UserBankAccount::create([
                'user_id' => $u->id,
                'bank_name' => fake()->randomElement(['Vietcombank', 'Techcombank', 'MB Bank', 'ACB']),
                'account_holder' => strtoupper(fake()->name()),
                'account_number' => (string) rand(1000000000, 9999999999),
                'is_default' => true,
                'status' => 'active',
            ]);
        }

        $this->command->info('✓ Users + avatars: 62');
    }
}