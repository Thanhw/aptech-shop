<?php

namespace Database\Seeders;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Comment mẫu theo số sao — tự nhiên, có cả khen và chê.
     */
    protected array $commentsByRating = [
        5 => [
            'Sản phẩm tuyệt vời, đóng gói cẩn thận, giao hàng nhanh!',
            'Chất lượng vượt mong đợi, sẽ ủng hộ shop dài dài.',
            'Hàng chính hãng, giá tốt, nhân viên tư vấn nhiệt tình.',
            'Mua lần 2 rồi, vẫn rất hài lòng. 5 sao!',
            'Đúng mô tả, ship nhanh, đóng gói đẹp. Rất đáng tiền.',
            'Sản phẩm xịn hơn ảnh, dùng thử 1 tuần vẫn ngon.',
            'Shop uy tín, giao đúng hẹn. Sẽ giới thiệu bạn bè.',
            'Chất lượng miễn bàn, giá cả hợp lý. Recommend!',
            'Đóng gói kỹ, có tặng kèm quà nhỏ. Rất hài lòng.',
            'Hàng y hình, dùng mượt, pin trâu. 5 sao xứng đáng.',
        ],
        4 => [
            'Sản phẩm tốt, chỉ tiếc giao hàng hơi chậm 1 ngày.',
            'Chất lượng ổn trong tầm giá, đóng gói bình thường.',
            'Hàng đúng mô tả, nhưng hộp bị móp nhẹ khi nhận.',
            'Dùng tốt, nhưng màu thực tế hơi khác ảnh chút.',
            'Giá hợp lý, sản phẩm ok, chỉ thiếu phụ kiện đi kèm.',
            'Chất lượng ổn định, sẽ mua lại lần sau.',
            'Tạm ổn, không có gì đặc sắc nhưng dùng được.',
            'Ship nhanh, hàng ok, nhân viên thân thiện.',
        ],
        3 => [
            'Sản phẩm tạm được, không như kỳ vọng lắm.',
            'Chất lượng ở mức trung bình, giá hơi cao.',
            'Dùng được nhưng đóng gói sơ sài, hộp bị bẩn.',
            'Hàng giống mô tả nhưng cảm giác không bền.',
            'OK trong tầm giá, không có gì nổi bật.',
            'Nhận hàng hơi trầy xước, nhưng vẫn dùng được.',
            'Không tệ cũng không tốt, tùy cảm nhận.',
        ],
        2 => [
            'Sản phẩm không giống mô tả, hơi thất vọng.',
            'Chất lượng kém hơn mong đợi, giao hàng chậm.',
            'Hàng bị lỗi nhẹ, shop chưa hỗ trợ nhiệt tình.',
            'Đóng gói cẩu thả, sản phẩm bị xước khi nhận.',
            'Giá cao so với chất lượng nhận được.',
            'Không đúng kích thước như đã đặt.',
        ],
        1 => [
            'Hàng lỗi, shop không đổi trả. Rất thất vọng!',
            'Không phải hàng chính hãng như quảng cáo.',
            'Giao sai sản phẩm, liên hệ shop không phản hồi.',
            'Chất lượng quá kém, không nên mua.',
            'Sản phẩm hỏng khi nhận, shop đùn đẩy trách nhiệm.',
        ],
    ];

    public function run(): void
    {
        $products = Product::all();
        $buyers = User::where('username', 'like', 'buyer%')->get();

        if ($products->isEmpty() || $buyers->isEmpty()) {
            $this->command->warn('Thiếu product/buyer, bỏ qua ReviewSeeder');
            return;
        }

        // Lấy tất cả order_items đã completed để link review vào
        $completedItems = OrderItem::whereHas('sellerOrder.order', function ($q) {
            $q->where('status', 'completed');
        })->get();

        $usedItemIds = Review::pluck('order_item_id')->filter()->all();

        $target = 250;
        $this->command->info("🚀 Tạo $target reviews...");
        $bar = $this->command->getOutput()->createProgressBar($target);
        $bar->start();

        $created = 0;
        $attempts = 0;
        $maxAttempts = $target * 10;

        while ($created < $target && $attempts < $maxAttempts) {
            $attempts++;

            $product = $products->random();
            $buyer = $buyers->random();

            // Rating theo phân phối thực tế (nhiều 5-4 sao, ít 1-2 sao)
            $rating = $this->weightedRating();

            // Chọn order_item chưa có review (nếu có)
            $orderItemId = null;
            if ($completedItems->isNotEmpty()) {
                $candidates = $completedItems
                    ->where('product_id', $product->id)
                    ->whereNotIn('id', $usedItemIds);

                if ($candidates->isNotEmpty()) {
                    $item = $candidates->random();
                    $orderItemId = $item->id;
                    $usedItemIds[] = $item->id;
                }
            }

            // Nếu không có order_item → vẫn tạo review (order_item_id = null)
            // (schema cho phép nullable)
            Review::create([
                'order_item_id' => $orderItemId,
                'product_id' => $product->id,
                'seller_id' => $product->seller_id,
                'user_id' => $buyer->id,
                'rating' => $rating,
                'comment' => fake()->boolean(85)
                    ? fake()->randomElement($this->commentsByRating[$rating])
                    : null,
                'status' => $this->randomStatus(),
                'created_at' => now()->subDays(rand(0, 180)),
                'updated_at' => now(),
            ]);

            $created++;
            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("✅ Đã tạo $created reviews");

        // ===== Cập nhật rating_avg cho seller_profiles + stores =====
        $this->updateSellerRatings();
    }

    /**
     * Phân phối rating thực tế: 5★ 50%, 4★ 30%, 3★ 12%, 2★ 5%, 1★ 3%
     */
    protected function weightedRating(): int
    {
        $r = rand(1, 100);
        if ($r <= 50) return 5;
        if ($r <= 80) return 4;
        if ($r <= 92) return 3;
        if ($r <= 97) return 2;
        return 1;
    }

    protected function randomStatus(): string
    {
        // Không còn trạng thái 'pending' — luôn published khi tạo
        $r = rand(1, 100);
        if ($r <= 92) return 'published';  // 92%
        return 'hidden';                    // 8% (đã bị mod ẩn)
    }

    protected function updateSellerRatings(): void
    {
        \App\Models\SellerProfile::all()->each(function ($profile) {
            $stats = Review::where('seller_id', $profile->user_id)
                ->where('status', 'published')
                ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')
                ->first();

            if ($stats && $stats->total > 0) {
                $profile->update([
                    'rating_avg' => round($stats->avg_rating, 2),
                    'rating_count' => $stats->total,
                ]);

                // Cập nhật luôn store tương ứng
                \App\Models\Store::where('user_id', $profile->user_id)->update([
                    'rating_avg' => round($stats->avg_rating, 2),
                    'rating_count' => $stats->total,
                ]);
            }
        });

        $this->command->info('✓ Đã cập nhật rating_avg cho seller_profiles & stores');
    }
}
