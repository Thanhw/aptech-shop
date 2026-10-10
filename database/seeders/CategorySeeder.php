<?php

namespace Database\Seeders;

use App\Models\Category;
use Database\Seeders\Concerns\DownloadsImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    use DownloadsImages;

    public function run(): void
    {
        $parents = [
            'Điện thoại & Tablet' => ['iPhone', 'Samsung', 'Xiaomi', 'Oppo', 'Phụ kiện'],
            'Laptop & PC' => ['Laptop Gaming', 'Laptop Văn phòng', 'PC Build', 'Linh kiện'],
            'Thời trang' => ['Nam', 'Nữ', 'Trẻ em', 'Giày dép', 'Túi xách'],
            'Nhà cửa & Đời sống' => ['Nội thất', 'Trang trí', 'Nhà bếp', 'Vệ sinh'],
            'Sách & Văn phòng' => ['Sách', 'Văn phòng phẩm'],
            'Thể thao & Du lịch' => ['Dụng cụ thể thao', 'Xe đạp', 'Cắm trại'],
            'Mẹ & Bé' => ['Đồ chơi', 'Quần áo bé'],
            'Sức khỏe & Sắc đẹp' => ['Mỹ phẩm', 'Chăm sóc da'],
            'Ô tô & Xe máy' => ['Phụ tùng xe', 'Dầu nhớt'],
            'Âm thanh & Camera' => ['Tai nghe', 'Loa', 'Camera', 'Micro'],
        ];

        // Gom specs tải song song
        $specs = [];
        foreach ($parents as $parentName => $children) {
            $specs[] = ['dir' => 'categories/icons',  'seed' => 'icon-'   . $parentName, 'w' => 64,  'h' => 64,  'text' => $parentName];
            $specs[] = ['dir' => 'categories/images', 'seed' => 'image-'  . $parentName, 'w' => 600, 'h' => 400, 'text' => $parentName];
            $specs[] = ['dir' => 'categories/banners','seed' => 'banner-' . $parentName, 'w' => 1200,'h' => 400, 'text' => $parentName];
            foreach ($children as $childName) {
                $specs[] = ['dir' => 'categories/images', 'seed' => 'image-' . $childName, 'w' => 600, 'h' => 400, 'text' => $childName];
            }
        }

        $this->command->info('⬇ Đang tải ~100 ảnh cho categories (icon + image + banner)...');
        $paths = $this->downloadImagesBatch($specs);

        $idx = 0;
        foreach ($parents as $parentName => $children) {
            $icon   = $paths[$idx++];
            $image  = $paths[$idx++];
            $banner = $paths[$idx++];

            $parent = Category::create([
                'parent_id' => null,
                'name' => $parentName,
                'slug' => Str::slug($parentName) . '-' . Str::random(4),
                'description' => "Danh mục $parentName",
                'image' => $image,
                'icon' => $icon,
                'banner' => $banner,
                'status' => 'active',
                'sort_order' => 0,
            ]);

            foreach ($children as $childName) {
                $childImage = $paths[$idx++];
                Category::create([
                    'parent_id' => $parent->id,
                    'name' => $childName,
                    'slug' => Str::slug($childName) . '-' . Str::random(4),
                    'description' => "Danh mục con $childName",
                    'image' => $childImage,
                    'icon' => null,
                    'banner' => null,
                    'status' => 'active',
                    'sort_order' => 0,
                ]);
            }
        }

        $this->command->info('✓ Categories + ảnh thật');
    }
}