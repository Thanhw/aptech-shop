<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->take(20)->get();

        if ($users->isEmpty()) {
            $this->command->warn('Không có user nào để seed notification');
            return;
        }

        $samples = [
            [
                'type' => 'order',
                'title' => 'Đơn hàng #ORD123456 đã được xác nhận',
                'content' => 'Người bán đã xác nhận đơn hàng của bạn và đang chuẩn bị giao.',
            ],
            [
                'type' => 'payment',
                'title' => 'Nạp tiền thành công',
                'content' => 'Bạn đã nạp thành công 500,000đ vào ví.',
            ],
            [
                'type' => 'promotion',
                'title' => 'Khuyến mãi cuối tuần - Giảm 20%',
                'content' => 'Áp dụng cho tất cả sản phẩm điện tử. Nhanh tay đặt hàng!',
            ],
            [
                'type' => 'system',
                'title' => 'Chào mừng bạn đến với AptechShop',
                'content' => 'Cảm ơn bạn đã đăng ký tài khoản. Bắt đầu mua sắm ngay!',
            ],
            [
                'type' => 'order',
                'title' => 'Đơn hàng đã giao thành công',
                'content' => 'Đơn hàng #ORD789012 của bạn đã được giao. Vui lòng đánh giá sản phẩm.',
            ],
            [
                'type' => 'message',
                'title' => 'Tin nhắn mới từ người bán',
                'content' => 'Người bán TechWorld vừa gửi cho bạn một tin nhắn.',
            ],
            [
                'type' => 'promotion',
                'title' => 'Mã giảm giá độc quyền cho bạn',
                'content' => 'Nhập mã WELCOME50 để được giảm 50,000đ cho đơn hàng đầu tiên.',
            ],
            [
                'type' => 'payment',
                'title' => 'Hoàn tiền thành công',
                'content' => 'Đơn hàng #ORD456789 đã được hoàn tiền 200,000đ vào ví.',
            ],
        ];

        $count = 0;
        foreach ($users as $user) {
            // Mỗi user có 3-6 notifications
            $numNotifications = rand(3, 6);

            foreach (array_rand($samples, $numNotifications) as $idx) {
                $sample = $samples[$idx];

                Notification::create([
                    'user_id' => $user->id,
                    'type' => $sample['type'],
                    'title' => $sample['title'],
                    'content' => $sample['content'],
                    'data' => [
                        'url' => fake()->boolean(60) ? '/orders' : null,
                    ],
                    'read_at' => fake()->boolean(40) ? now()->subDays(rand(1, 5)) : null,
                    'created_at' => now()->subDays(rand(0, 30)),
                ]);

                $count++;
            }
        }

        $this->command->info("✓ Created $count notifications for " . $users->count() . " users");
    }
}