<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\SellerOrder;
use App\Services\NotificationService;

class SellerOrderObserver
{
    /**
     * Khi SellerOrder được TẠO MỚI → notify seller
     */
    public function created(SellerOrder $sellerOrder): void
    {
        $order = $sellerOrder->order;
        if (! $order) return;

        $buyer = $order->buyer;
        $buyerName = $buyer?->username ?? 'Khách hàng';

        NotificationService::send(
            userId: $sellerOrder->seller_id,
            type: 'order',
            title: "Đơn hàng mới #{$order->order_code}-{$sellerOrder->id}",
            content: "Bạn có đơn hàng mới từ {$buyerName}. Vui lòng xác nhận.",
            data: [
                'url'             => "/seller/orders/{$sellerOrder->id}",
                'order_id'        => $order->id,
                'seller_order_id' => $sellerOrder->id,
            ]
        );
    }

    /**
     * Khi SellerOrder UPDATE status → recalc Order + notify buyer
     */
    public function updated(SellerOrder $sellerOrder): void
    {
        // 1. Recalc order status
        $this->recalculateOrderStatus($sellerOrder->order);

        // 2. Notify buyer khi status thay đổi
        if ($sellerOrder->wasChanged('status')) {
            $this->notifyBuyer($sellerOrder);
        }
    }

    /**
     * Recalc Order.status dựa trên các SellerOrder.status
     */
    private function recalculateOrderStatus(?Order $order): void
    {
        if (! $order) return;

        $statuses = $order->sellerOrders()->pluck('status')->toArray();
        if (empty($statuses)) return;

        $counts = array_count_values($statuses);
        $total = count($statuses);

        // Số đơn con KHÔNG bị cancelled/refunded
        $activeCount = $total - ($counts['cancelled'] ?? 0) - ($counts['refunded'] ?? 0);

        $newStatus = match (true) {
            // TẤT CẢ cancelled/refunded → Order cancelled
            $activeCount === 0 => 'cancelled',

            // TẤT CẢ completed → Order completed
            ($counts['completed'] ?? 0) === $total => 'completed',

            // ✅ MỚI: Tất cả active đều completed (bỏ qua cancelled)
            // VD: 1 cancelled, 2 completed → Order = completed
            $activeCount > 0 && ($counts['completed'] ?? 0) === $activeCount => 'completed',

            // Có ít nhất 1 shipping → shipping
            ($counts['shipping'] ?? 0) > 0 => 'shipping',

            // Có ít nhất 1 preparing → processing
            ($counts['preparing'] ?? 0) > 0 => 'processing',

            // Có ít nhất 1 confirmed → processing
            ($counts['confirmed'] ?? 0) > 0 => 'processing',

            // Còn lại → pending
            default => 'pending',
        };

        // Chỉ update nếu thay đổi
        if ($order->status !== $newStatus) {
            $order->update(['status' => $newStatus]);

            // Đặc biệt: khi Order completed → notify seller nhận tiền
            // (chỉ gửi cho shop có status = completed)
            if ($newStatus === 'completed') {
                foreach ($order->sellerOrders as $so) {
                    if ($so->status !== 'completed') continue;

                    $amount = number_format($so->total_amount, 0, ',', '.');

                    NotificationService::send(
                        userId: $so->seller_id,
                        type: 'payment',
                        title: "Đơn #{$order->order_code}-{$so->id} đã hoàn thành",
                        content: "Bạn nhận +{$amount}đ vào ví thanh toán.",
                        data: [
                            'url'             => "/seller/wallet",
                            'order_id'        => $order->id,
                            'seller_order_id' => $so->id,
                        ]
                    );
                }
            }
        }
    }

    /**
     * Notify buyer khi SellerOrder đổi status
     */
    private function notifyBuyer(SellerOrder $sellerOrder): void
    {
        $order = $sellerOrder->order;
        if (! $order) return;

        $seller = $sellerOrder->seller;
        $sellerName = $seller?->username ?? 'Người bán';
        $newStatus = $sellerOrder->status;
        $code = "{$order->order_code}-{$sellerOrder->id}";

        // ✅ MỚI: URL trỏ đến SellerOrder (đúng route mới)
        $url = "/orders/{$sellerOrder->id}";

        [$title, $content] = match ($newStatus) {
            'confirmed' => [
                "Đơn #{$code} — {$sellerName} đã xác nhận",
                "Người bán đã xác nhận đơn hàng của bạn.",
            ],
            'preparing' => [
                "Đơn #{$code} — {$sellerName} đang chuẩn bị hàng",
                "Người bán đang đóng gói sản phẩm cho bạn.",
            ],
            'shipping' => [
                "Đơn #{$code} — {$sellerName} đã gửi hàng",
                "Đơn hàng đang trên đường đến bạn.",
            ],
            'completed' => [
                "Đơn #{$code} — {$sellerName} đã giao thành công",
                "Cảm ơn bạn đã mua hàng!",
            ],
            'cancelled' => [
                "Đơn #{$code} — {$sellerName} đã hủy đơn",
                "Người bán đã hủy phần đơn hàng này.",
            ],
            default => [null, null],
        };

        if (! $title) return;

        NotificationService::send(
            userId: $order->buyer_id,
            type: 'order',
            title: $title,
            content: $content,
            data: [
                'url'             => $url,
                'order_id'        => $order->id,
                'seller_order_id' => $sellerOrder->id,
            ]
        );
    }
}