<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Store;
use App\Models\Tag;
use Database\Seeders\Concerns\DownloadsImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    use DownloadsImages;

    protected array $samples = [
        'iPhone' => ['iPhone 15 Pro Max', 'iPhone 15', 'iPhone 14 Pro', 'iPhone 13'],
        'Samsung' => ['Galaxy S24 Ultra', 'Galaxy S23', 'Galaxy Z Fold 5', 'Galaxy A54'],
        'Xiaomi' => ['Xiaomi 14', 'Redmi Note 13', 'POCO X6'],
        'Oppo' => ['Oppo Find X7', 'Oppo Reno 11', 'Oppo A98'],
        'Phụ kiện' => ['Ốp lưng', 'Sạc nhanh', 'Cáp Type-C', 'Kính cường lực'],
        'Laptop Gaming' => ['ASUS ROG Strix', 'Acer Nitro 5', 'MSI Katana', 'Lenovo Legion'],
        'Laptop Văn phòng' => ['Dell XPS 13', 'HP Envy', 'MacBook Air M2', 'ThinkPad X1'],
        'PC Build' => ['PC Gaming RGB', 'PC Workstation', 'PC Mini ITX'],
        'Linh kiện' => ['RAM DDR5', 'SSD NVMe', 'VGA RTX 4070', 'CPU Intel i7'],
        'Nam' => ['Áo sơ mi nam', 'Quần jean nam', 'Áo khoác nam', 'Áo thun nam'],
        'Nữ' => ['Váy nữ', 'Áo kiểu nữ', 'Quần baggy nữ', 'Đầm công sở'],
        'Trẻ em' => ['Áo bé trai', 'Váy bé gái', 'Quần short bé', 'Set đồ bé'],
        'Giày dép' => ['Nike Air Force 1', 'Adidas Ultraboost', 'Converse CT', 'Vans Old Skool'],
        'Túi xách' => ['Túi LV', 'Túi Gucci', 'Túi Coach', 'Túi Hermes'],
        'Nội thất' => ['Sofa da', 'Bàn ăn gỗ', 'Giường ngủ', 'Tủ quần áo'],
        'Trang trí' => ['Tranh treo tường', 'Đèn LED', 'Cây cảnh mini', 'Thảm trải sàn'],
        'Nhà bếp' => ['Nồi chiên không dầu', 'Máy xay sinh tố', 'Bộ dao nhà bếp'],
        'Vệ sinh' => ['Máy hút bụi', 'Cây lau nhà', 'Nước lau sàn'],
        'Sách' => ['Sách lập trình', 'Tiểu thuyết', 'Sách kỹ năng', 'Truyện tranh'],
        'Văn phòng phẩm' => ['Bút bi', 'Sổ tay', 'Balo laptop', 'Kẹp tài liệu'],
        'Dụng cụ thể thao' => ['Tạ tay', 'Thảm yoga', 'Dây nhảy', 'Bóng đá'],
        'Xe đạp' => ['Xe đạp thể thao', 'Xe đạp điện', 'Xe đạp trẻ em'],
        'Cắm trại' => ['Lều cắm trại', 'Túi ngủ', 'Bếp gas mini'],
        'Đồ chơi' => ['Lego', 'Xe điều khiển', 'Búp bê', 'Rubik'],
        'Quần áo bé' => ['Bộ body bé', 'Áo len bé', 'Quần legging bé'],
        'Mỹ phẩm' => ['Son môi', 'Kem nền', 'Phấn mắt', 'Nước hoa'],
        'Chăm sóc da' => ['Sữa rửa mặt', 'Kem dưỡng', 'Serum vitamin C', 'Mặt nạ'],
        'Phụ tùng xe' => ['Lốp xe', 'Gương xe', 'Đèn pha', 'Baga'],
        'Dầu nhớt' => ['Dầu động cơ', 'Dầu hộp số', 'Dầu phanh'],
        'Tai nghe' => ['AirPods Pro 2', 'Sony WH-1000XM5', 'JBL Tune', 'Bose QC45'],
        'Loa' => ['JBL Charge 5', 'Marshall Emberton', 'Sony SRS-XB', 'Bose SoundLink'],
        'Camera' => ['Canon EOS R6', 'Sony A7 IV', 'Nikon Z6', 'Fujifilm X-T5'],
        'Micro' => ['Shure SM7B', 'Audio-Technica AT2020', 'Rode NT1'],
    ];

    protected array $generic = [
        'Sản phẩm cao cấp',
        'Hàng chính hãng',
        'Combo tiết kiệm',
        'Phiên bản giới hạn',
        'Hàng nhập khẩu',
        'Bán chạy nhất',
        'Khuyến mãi hot',
        'Hàng mới về',
    ];

    public function run(): void
    {
        if (! file_exists(public_path('storage'))) {
            $this->command->error('❌ Chạy trước: php artisan storage:link');
            return;
        }

        $stores = Store::all();
        $leafCategories = Category::whereNotNull('parent_id')->get();
        $categoryCount = $leafCategories->count();
        $tags = Tag::all();

        if ($stores->isEmpty() || $leafCategories->isEmpty()) {
            $this->command->error('❌ Cần chạy StoreSeeder & CategorySeeder trước!');
            return;
        }

        $target = 100;
        $this->command->info("🚀 Tạo $target sản phẩm + ảnh thật...");
        $bar = $this->command->getOutput()->createProgressBar($target);
        $bar->start();

        for ($i = 0; $i < $target; $i++) {
            $store = $stores->random();
            $category = $leafCategories->random();
            $catName = $category->name;
            $category = $leafCategories[$i % $categoryCount];

            $pool = $this->samples[$catName] ?? $this->generic;
            $baseName = fake()->randomElement($pool);
            $title = $baseName . ' - ' . strtoupper(Str::random(4));

            $price = fake()->randomFloat(2, 50000, 50000000);
            $originalPrice = fake()->boolean(60)
                ? round($price * fake()->randomFloat(2, 1.05, 1.4), 2)
                : null;

            $product = Product::create([
                'seller_id' => $store->user_id,
                'store_id' => $store->id,
                'category_id' => $category->id,
                'title' => $title,
                'slug' => Str::slug($title) . '-' . Str::random(6),
                'description' => fake()->paragraphs(3, true),
                'video_url' => fake()->boolean(30)
                    ? 'https://www.youtube.com/watch?v=' . Str::random(11)
                    : null,
                'price' => $price,
                'original_price' => $originalPrice,
                'condition_type' => fake()->randomElement(['new', 'like_new', 'used_good', 'used_fair']),
                'listing_type' => fake()->randomElement(['fixed_price', 'negotiable']),
                'quantity' => rand(1, 100),
                'weight' => fake()->randomFloat(2, 0.1, 20),
                'dimensions' => rand(5, 50) . 'x' . rand(5, 50) . 'x' . rand(5, 50) . ' cm',
                'warranty_info' => fake()->randomElement(['12 tháng', '24 tháng', '6 tháng', 'Không bảo hành']),
                'location_province' => fake()->randomElement(['Hà Nội', 'TP.HCM', 'Đà Nẵng', 'Cần Thơ']),
                'location_district' => 'Quận ' . rand(1, 12),
                'location_ward' => 'Phường ' . rand(1, 20),
                'status' => 'active',
                'views' => rand(0, 10000),
                'is_boosted' => fake()->boolean(15),
                'boosted_until' => fake()->boolean(15) ? now()->addDays(rand(1, 30)) : null,
                'published_at' => now()->subDays(rand(0, 365)),
                'expires_at' => now()->addDays(rand(30, 365)),
            ]);

            $this->attachImages($product, $catName, rand(3, 5));

            if (fake()->boolean(50)) {
                $variantNames = ['Màu Đen', 'Màu Trắng', 'Size M', 'Size L', 'Loại A', 'Loại B'];
                foreach (array_slice($variantNames, 0, rand(2, 4)) as $vn) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $vn,
                        'sku' => strtoupper(Str::random(8)),
                        'price' => round($price * fake()->randomFloat(2, 0.9, 1.2), 2),
                        'quantity' => rand(0, 50),
                        'status' => 'active',
                    ]);
                }
            }

            if ($tags->isNotEmpty()) {
                foreach ($tags->random(rand(1, min(4, $tags->count()))) as $tag) {
                    $product->tags()->attach($tag->id);
                }
            }

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("✅ Đã tạo $target sản phẩm + ảnh thật");

        foreach ($stores as $store) {
            $store->update([
                'total_products' => Product::where('store_id', $store->id)->count(),
            ]);
        }
    }

    protected function attachImages(Product $product, string $keyword, int $count): void
    {
        $dir = "products/{$product->id}";

        $specs = [];
        for ($i = 0; $i < $count; $i++) {
            $specs[] = [
                'dir' => $dir,
                'seed' => 'p-' . $product->id . '-img-' . $i . '-' . Str::random(4),
                'w' => 800,
                'h' => 800,
                'text' => $product->title,
            ];
        }

        $paths = $this->downloadImagesBatch($specs);

        foreach ($paths as $i => $path) {
            ProductImage::create([
                'product_id' => $product->id,
                'path' => $path,
                'alt_text' => $product->title . ' - ảnh ' . ($i + 1),
                'sort_order' => $i,
                'is_primary' => $i === 0,
            ]);
        }
    }
}
