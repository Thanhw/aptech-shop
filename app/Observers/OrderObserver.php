<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\NotificationService;

class OrderObserver
{
    /**
     * Khi Order status thay đổi → notify buyer
     * (Trường hợp status ở Order thay đổi, không phải SellerOrder)
     */
    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $newStatus = $order->status;

        [$title, $content] = match ($newStatus) {
            'confirmed'  => [
                "Đơn #{$order->order_code} đã được xác nhận",
                "Đơn hàng của bạn đã được xác nhận.",
            ],
            'processing' => [
                "Đơn #{$order->order_code} đang xử lý",
                "Đơn hàng đang được chuẩn bị.",
            ],
            'shipping'   => [
                "Đơn #{$order->order_code} đang giao",
                "Đơn hàng đang trên đường đến bạn.",
            ],
            'completed'  => [
                "Đơn #{$order->order_code} đã hoàn thành",
                "Cảm ơn bạn đã mua hàng!",
            ],
            'cancelled'  => [
                "Đơn #{$order->order_code} đã hủy",
                "Đơn hàng của bạn đã bị hủy.",
            ],
            'refunded'   => [
                "Đơn #{$order->order_code} đã hoàn tiền",
                "Tiền đã được hoàn về ví của bạn.",
            ],
            default      => [null, null],
        };

        if (! $title) {
            return;
        }

        NotificationService::send(
            userId: $order->buyer_id,
            type: 'order',
            title: $title,
            content: $content,
            data: [
                'url'      => "/orders/{$order->id}",
                'order_id' => $order->id,
            ]
        );
    }
}