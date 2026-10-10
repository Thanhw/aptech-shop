<?php

namespace Database\Seeders;

use App\Models\CartItem;
use App\Models\Conversation;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Dispute;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductPromotion;
use App\Models\PromotionUsage;
use App\Models\Refund;
use App\Models\Report;
use App\Models\SearchHistory;
use App\Models\Store;
use App\Models\StoreFollow;
use App\Models\User;
use App\Models\UserVip;
use App\Models\VipPackage;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;

class MiscSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $buyers = User::where('username', 'like', 'buyer%')->get();
        $sellers = User::where('username', 'like', 'seller%')->get();
        $products = Product::all();
        $orders = Order::all();
        $stores = Store::all();
        $coupons = Coupon::all();
        $vipPackages = VipPackage::all();
        $admin = User::where('role', 'admin')->first();

        // ===== NOTIFICATIONS =====
        foreach ($users as $u) {
            for ($i = 0; $i < rand(3, 8); $i++) {
                Notification::create([
                    'user_id' => $u->id,
                    'type' => fake()->randomElement(['order', 'promotion', 'message', 'system']),
                    'title' => fake()->sentence(4),
                    'content' => fake()->paragraph(),
                    'data' => ['ref' => rand(1, 100)],
                    'read_at' => fake()->boolean(40) ? now() : null,
                ]);
            }
        }

        // ===== USER VIPS =====
        foreach ($sellers->random(min(10, $sellers->count())) as $s) {
            $pkg = $vipPackages->random();
            $start = now()->subDays(rand(0, 30));
            UserVip::create([
                'user_id' => $s->id,
                'vip_package_id' => $pkg->id,
                'start_date' => $start,
                'end_date' => $start->copy()->addDays($pkg->duration_days),
                'status' => fake()->randomElement(['active', 'expired']),
            ]);
        }

        // ===== WISHLISTS =====
        foreach ($buyers as $b) {
            foreach ($products->random(rand(3, 10)) as $p) {
                Wishlist::firstOrCreate([
                    'user_id' => $b->id,
                    'product_id' => $p->id,
                ]);
            }
        }

        // ===== CART ITEMS =====
        foreach ($buyers as $b) {
            foreach ($products->random(rand(1, 5)) as $p) {
                CartItem::create([
                    'user_id' => $b->id,
                    'product_id' => $p->id,
                    'variant_id' => null,
                    'quantity' => rand(1, 5),
                ]);
            }
        }

        // ===== WALLET TRANSACTIONS =====
        foreach (Wallet::all() as $w) {
            $balance = $w->balance;
            for ($i = 0; $i < rand(3, 10); $i++) {
                $type = fake()->randomElement(['deposit', 'withdrawal', 'payment', 'refund', 'commission', 'bonus']);
                $amount = rand(10000, 1000000);
                $before = $balance;
                $after = $type === 'withdrawal' || $type === 'payment'
                    ? max(0, $balance - $amount)
                    : $balance + $amount;

                WalletTransaction::create([
                    'wallet_id' => $w->id,
                    'type' => $type,
                    'amount' => $amount,
                    'balance_before' => $before,
                    'balance_after' => $after,
                    'reference_type' => null,
                    'reference_id' => null,
                    'description' => 'Giao dịch ' . $type,
                    'status' => 'completed',
                ]);
                $balance = $after;
            }
            $w->update(['balance' => $balance]);
        }

        // ===== CONVERSATIONS + MESSAGES =====
        foreach ($buyers->random(min(20, $buyers->count())) as $b) {
            $s = $sellers->random();
            $conv = Conversation::create([
                'buyer_id' => $b->id,
                'seller_id' => $s->id,
                'product_id' => $products->random()->id,
                'status' => fake()->randomElement(['active', 'closed']),
            ]);

            for ($i = 0; $i < rand(3, 10); $i++) {
                $sender = fake()->boolean() ? $b : $s;
                $msg = Message::create([
                    'conversation_id' => $conv->id,
                    'sender_id' => $sender->id,
                    'content' => fake()->sentence(rand(5, 15)),
                    'attachment_path' => null,
                    'is_read' => fake()->boolean(60),
                    'read_at' => fake()->boolean(60) ? now() : null,
                ]);
            }
        }

        // ===== REPORTS =====
        for ($i = 0; $i < 30; $i++) {
            Report::create([
                'reporter_id' => $buyers->random()->id,
                'reported_user_id' => fake()->boolean(50) ? $sellers->random()->id : null,
                'product_id' => fake()->boolean(70) ? $products->random()->id : null,
                'reason' => fake()->randomElement(['spam', 'fraud', 'fake_product', 'prohibited_item', 'inappropriate_content', 'other']),
                'description' => fake()->paragraph(),
                'status' => fake()->randomElement(['pending', 'reviewing', 'resolved', 'rejected']),
                'handled_by' => fake()->boolean(40) ? $admin?->id : null,
                'handled_at' => fake()->boolean(40) ? now() : null,
                'admin_note' => fake()->boolean(40) ? fake()->sentence() : null,
            ]);
        }

        // ===== DISPUTES =====
        $completedOrders = $orders->where('status', 'completed');
        foreach ($completedOrders->random(min(10, $completedOrders->count())) as $o) {
            Dispute::create([
                'order_id' => $o->id,
                'reporter_id' => $o->buyer_id,
                'type' => fake()->randomElement(['not_received', 'not_as_described', 'damaged', 'other']),
                'description' => fake()->paragraph(),
                'status' => fake()->randomElement(['pending', 'processing', 'resolved', 'rejected']),
                'resolved_by' => fake()->boolean(40) ? $admin?->id : null,
                'resolved_at' => fake()->boolean(40) ? now() : null,
                'resolution_note' => fake()->boolean(40) ? fake()->sentence() : null,
            ]);
        }

        // ===== REFUNDS =====
        $paidOrders = $orders->whereIn('payment_status', ['paid', 'refunded']);
        foreach ($paidOrders->random(min(10, $paidOrders->count())) as $o) {
            $payment = Payment::where('order_id', $o->id)->first();
            $so = $o->sellerOrders()->first();
            Refund::create([
                'order_id' => $o->id,
                'seller_order_id' => $so?->id,
                'payment_id' => $payment?->id,
                'amount' => $o->total_amount * fake()->randomFloat(2, 0.3, 1.0),
                'reason' => fake()->sentence(),
                'status' => fake()->randomElement(['pending', 'approved', 'rejected', 'completed']),
                'handled_by' => fake()->boolean(50) ? $admin?->id : null,
                'handled_at' => fake()->boolean(50) ? now() : null,
            ]);
        }

        // ===== COUPON USAGES =====
        foreach ($orders->random(min(30, $orders->count())) as $o) {
            if ($coupons->isEmpty()) break;
            $c = $coupons->random();
            try {
                CouponUsage::create([
                    'coupon_id' => $c->id,
                    'user_id' => $o->buyer_id,
                    'order_id' => $o->id,
                    'discount_amount' => rand(10000, 200000),
                ]);
            } catch (\Throwable $e) {
                // unique constraint skip
            }
        }

        // ===== STORE FOLLOWS =====
        foreach ($buyers as $b) {
            foreach ($stores->random(rand(1, 5)) as $st) {
                try {
                    StoreFollow::create([
                        'user_id' => $b->id,
                        'store_id' => $st->id,
                    ]);
                } catch (\Throwable $e) {
                    // duplicate skip
                }
            }
        }

        // ===== SEARCH HISTORIES =====
        $keywords = ['iPhone', 'laptop', 'giày', 'áo', 'sách', 'tai nghe',
                     'camera', 'son môi', 'xe đạp', 'đồ chơi', 'PC gaming'];
        foreach ($buyers as $b) {
            for ($i = 0; $i < rand(1, 5); $i++) {
                SearchHistory::create([
                    'user_id' => $b->id,
                    'keyword' => fake()->randomElement($keywords),
                ]);
            }
        }

        // ===== PRODUCT PROMOTIONS =====
        $promotions = [];
        foreach ($products->random(min(20, $products->count())) as $p) {
            $start = now()->subDays(rand(0, 30));
            $promo = ProductPromotion::create([
                'product_id' => $p->id,
                'user_id' => $p->seller_id,
                'promotion_type' => fake()->randomElement(['boost', 'featured', 'highlight']),
                'price' => rand(50000, 500000),
                'start_at' => $start,
                'end_at' => $start->copy()->addDays(rand(7, 60)),
                'status' => fake()->randomElement(['pending', 'active', 'expired', 'cancelled']),
            ]);
            $promotions[] = $promo;
        }

        // ===== PROMOTION USAGES =====
        foreach ($promotions as $promo) {
            if (! fake()->boolean(70)) continue;
            $payment = Payment::inRandomOrder()->first();
            PromotionUsage::create([
                'promotion_id' => $promo->id,
                'user_id' => $promo->user_id,
                'amount' => $promo->price,
                'payment_id' => $payment?->id,
            ]);
        }

        $this->command->info('✓ Misc: notifications, vips, wishlists, carts, wallets, chats, reports, disputes, refunds, coupons, follows, searches, promotions');
    }
}