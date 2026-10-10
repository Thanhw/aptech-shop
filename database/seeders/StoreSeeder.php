<?php

namespace Database\Seeders;

use App\Models\SellerProfile;
use App\Models\Store;
use Database\Seeders\Concerns\DownloadsImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    use DownloadsImages;

    public function run(): void
    {
        $sellers = SellerProfile::all();

        $specs = [];
        foreach ($sellers as $p) {
            $specs[] = ['dir' => 'stores/logos',   'seed' => 'store-logo-'   . $p->user_id, 'w' => 300, 'h' => 300, 'text' => $p->shop_name];
            $specs[] = ['dir' => 'stores/banners', 'seed' => 'store-banner-' . $p->user_id, 'w' => 1200,'h' => 400, 'text' => $p->shop_name];
        }

        $this->command->info('⬇ Đang tải ' . (count($specs)) . ' ảnh cho stores...');
        $paths = $this->downloadImagesBatch($specs);

        foreach ($sellers as $i => $profile) {
            Store::create([
                'user_id' => $profile->user_id,
                'name' => $profile->shop_name,
                'slug' => Str::slug($profile->shop_name) . '-' . $profile->user_id,
                'description' => $profile->bio,
                'logo' => $paths[$i * 2],         // <-- ẢNH THẬT
                'banner' => $paths[$i * 2 + 1],   // <-- ẢNH THẬT
                'status' => 'active',
                'rating_avg' => $profile->rating_avg,
                'rating_count' => $profile->rating_count,
                'total_products' => 0,
                'total_sales' => $profile->total_sales,
            ]);
        }
        $this->command->info('✓ Stores + logo/banner thật: ' . $sellers->count());
    }
}