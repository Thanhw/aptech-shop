<?php

namespace Database\Seeders;

use App\Models\Banner;
use Database\Seeders\Concerns\DownloadsImages;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    use DownloadsImages;

    public function run(): void
    {
        $positions = ['home_top', 'home_middle', 'sidebar', 'popup'];

        $specs = [];
        for ($i = 0; $i < 12; $i++) {
            $specs[] = [
                'dir' => 'banners',
                'seed' => 'banner-' . $i . '-' . $positions[$i % 4],
                'w' => 1200, 'h' => 400,
                'text' => 'Banner #' . ($i + 1),
            ];
        }

        $this->command->info('⬇ Đang tải 12 ảnh banner...');
        $paths = $this->downloadImagesBatch($specs);

        for ($i = 0; $i < 12; $i++) {
            Banner::create([
                'title' => 'Banner khuyến mãi #' . ($i + 1),
                'image' => $paths[$i],     // <-- ẢNH THẬT
                'link' => 'https://example.com/sale',
                'position' => $positions[$i % 4],
                'sort_order' => $i,
                'status' => 'active',
                'start_at' => now()->subDays(rand(0, 30)),
                'end_at' => now()->addDays(rand(1, 60)),
            ]);
        }
        $this->command->info('✓ Banners + ảnh thật: 12');
    }
}