<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\SellerOrder;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $buyers = User::where('username', 'like', 'buyer%')->get();
        $products = Product::all();
        $admin = User::where('role', 'admin')->first();

        if ($buyers->isEmpty() || $products->isEmpty()) {
            $this->command->warn('Thiếu buyer/product, bỏ qua OrderSeeder');
            return;
        }

        $this->command->info('🚀 Tạo 80 đơn hàng...');
        $bar = $this->command->getOutput()->createProgressBar(80);
        $bar->start();

        for ($i = 0; $i < 80; $i++) {
            $buyer = $buyers->random();
            $chosen = $products->random(rand(1, 4));

            // ✅ BƯỚC 1: Tính trước quantity cho từng sản phẩm
            $chosenWithQty = $chosen->map(function ($p) {
                return [
                    'product' => $p,
                    'quantity' => rand(1, 3),   // ← CHỈ RAND 1 LẦN
                ];
            });

            // ✅ BƯỚC 2: Tính subtotal từ data đã có
            $subtotal = $chosenWithQty->sum(fn($item) => $item['product']->price * $item['quantity']);

            $shipping = rand(15000, 50000);
            $discount = fake()->boolean(30) ? rand(10000, 100000) : 0;
            $total = $subtotal + $shipping - $discount;

            $status = fake()->randomElement(['pending', 'confirmed', 'processing', 'shipping', 'completed', 'cancelled']);
            $paymentStatus = match ($status) {
                'completed' => 'paid',
                'cancelled' => fake()->randomElement(['unpaid', 'refunded']),
                default => fake()->randomElement(['unpaid', 'paid']),
            };
            $method = fake()->randomElement(['cod', 'bank_transfer', 'wallet', 'vnpay', 'momo', 'zalopay']);

            $order = Order::create([
                'order_code' => 'ORD' . strtoupper(Str::random(10)),
                'buyer_id' => $buyer->id,
                'shipping_address_id' => $buyer->addresses()->first()?->id,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'discount_amount' => $discount,
                'total_amount' => $total,
                'payment_method' => $method,
                'payment_status' => $paymentStatus,
                'status' => $status,
                'buyer_note' => fake()->boolean(30) ? fake()->sentence() : null,
                'created_at' => now()->subDays(rand(0, 180)),   // ✅ Random 6 tháng
                'updated_at' => now()->subDays(rand(0, 180)),
            ]);

            // ✅ BƯỚC 3: Group theo seller (dùng data có sẵn quantity)
            $bySeller = $chosenWithQty->groupBy(fn($item) => $item['product']->seller_id);

            foreach ($bySeller as $sellerId => $items) {
                // Tính subtotal seller từ data đã có
                $sellerSubtotal = $items->sum(fn($item) => $item['product']->price * $item['quantity']);
                $commission = round($sellerSubtotal * 0.05, 2);

                $soStatus = match ($status) {
                    'completed' => 'completed',
                    'shipping' => 'shipping',
                    'cancelled' => 'cancelled',
                    default => fake()->randomElement(['pending', 'confirmed', 'preparing']),
                };

                $so = SellerOrder::create([
                    'order_id' => $order->id,
                    'seller_id' => $sellerId,
                    'subtotal' => $sellerSubtotal,
                    'shipping_fee' => 0,
                    'commission_fee' => $commission,
                    'total_amount' => $sellerSubtotal - $commission,
                    'status' => $soStatus,
                    'created_at' => $order->created_at,   // ← THÊM DÒNG NÀY
                    'updated_at' => $order->updated_at,   // ← THÊM DÒNG NÀY
                ]);

                // ✅ BƯỚC 4: Tạo items với quantity đã có
                foreach ($items as $itemData) {
                    $p = $itemData['product'];
                    $qty = $itemData['quantity'];

                    OrderItem::create([
                        'seller_order_id' => $so->id,
                        'product_id' => $p->id,
                        'variant_id' => null,
                        'product_title' => $p->title,
                        'variant_name' => null,
                        'quantity' => $qty,
                        'unit_price' => $p->price,
                        'subtotal' => $p->price * $qty,   // ← khớp với $sellerSubtotal
                    ]);
                }

                // Shipment
                if (in_array($soStatus, ['shipping', 'completed'])) {
                    Shipment::create([
                        'seller_order_id' => $so->id,
                        'carrier' => fake()->randomElement(['GHN', 'GHTK', 'Viettel Post', 'J&T']),
                        'tracking_number' => 'TRK' . strtoupper(Str::random(10)),
                        'shipping_fee' => rand(15000, 50000),
                        'status' => $soStatus === 'completed' ? 'delivered' : 'in_transit',
                        'shipped_at' => now()->subDays(rand(1, 10)),
                        'delivered_at' => $soStatus === 'completed' ? now()->subDays(rand(0, 5)) : null,
                        'created_at' => $order->created_at,   // ← THÊM
                        'updated_at' => $order->updated_at,   // ← THÊM
                    ]);
                }
            }

            // Payment
            Payment::create([
                'order_id' => $order->id,
                'transaction_code' => 'TXN' . strtoupper(Str::random(12)),
                'amount' => $total,
                'method' => $method,
                'status' => $paymentStatus === 'paid' ? 'completed'
                    : ($paymentStatus === 'refunded' ? 'refunded' : 'pending'),
                'provider' => $method,
                'provider_transaction_id' => Str::random(20),
                'paid_at' => $paymentStatus === 'paid' ? now() : null,
                'metadata' => ['note' => 'seeded'],
                'created_at' => $order->created_at,   // ← THÊM
                'updated_at' => $order->updated_at,   // ← THÊM
            ]);

            // Status history
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => $buyer->id,
                'old_status' => null,
                'new_status' => 'pending',
                'note' => 'Đơn hàng được tạo',
            ]);
            if ($status !== 'pending') {
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'changed_by' => $admin?->id,
                    'old_status' => 'pending',
                    'new_status' => $status,
                    'note' => 'Cập nhật trạng thái',
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info('✓ Orders: 80 (+ items, payments, shipments, reviews)');
    }
}
