<?php

namespace App\Http\Controllers\Web;

use App\Models\OrderStatusHistory;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SellerOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Danh sách đơn mua — hiển thị MỖI SELLER ORDER như 1 đơn riêng (giống Shopee)
     */
    public function myOrders(Request $request)
    {
        $currentUserId = Auth::id();

        // Query SellerOrder (không phải Order)
        $query = SellerOrder::with([
            'order.buyer',
            'order.shippingAddress',
            'seller.store',
            'items.product.images',
            'shipment',
        ])
            ->whereHas('order', function ($q) use ($currentUserId) {
                $q->where('buyer_id', $currentUserId);
            })
            ->latest('id');

        // Filter theo status
        $status = $request->input('status', 'all');
        if ($status === 'pending') {
            $query->where('status', 'pending');
        } elseif ($status === 'shipping') {
            $query->whereIn('status', ['confirmed', 'preparing', 'shipping']);
        } elseif ($status === 'completed') {
            $query->where('status', 'completed');
        } elseif ($status === 'cancelled') {
            $query->whereIn('status', ['cancelled', 'refunded']);
        }

        $sellerOrders = $query->paginate(10)->withQueryString();

        // Đếm theo status cho filter tabs
        $baseQuery = SellerOrder::whereHas('order', fn($q) => $q->where('buyer_id', $currentUserId));

        $statusCounts = [
            'pending'   => (clone $baseQuery)->where('status', 'pending')->count(),
            'shipping'  => (clone $baseQuery)->whereIn('status', ['confirmed', 'preparing', 'shipping'])->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'cancelled' => (clone $baseQuery)->whereIn('status', ['cancelled', 'refunded'])->count(),
        ];
        $totalOrders = array_sum($statusCounts);

        return view('orders.index', compact('sellerOrders', 'statusCounts', 'totalOrders'));
    }

    /**
     * Chi tiết 1 đơn của 1 shop (SellerOrder)
     */
    public function show(SellerOrder $sellerOrder)
    {
        // Kiểm tra quyền
        if ($sellerOrder->order->buyer_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem đơn hàng này!');
        }

        $sellerOrder->load([
            'order.buyer',
            'order.shippingAddress',
            'order.payments',
            'seller.store',
            'items.product.images',
            'shipment',
        ]);

        return view('orders.show', compact('sellerOrder'));
    }

    /**
     * Hủy 1 SellerOrder (chỉ shop đó)
     */
    public function cancel(SellerOrder $sellerOrder)
    {
        // Kiểm tra quyền
        if ($sellerOrder->order->buyer_id !== Auth::id()) {
            abort(403);
        }

        // Chỉ hủy khi pending hoặc confirmed
        if (! in_array($sellerOrder->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Không thể hủy đơn ở trạng thái này!');
        }

        $sellerOrder->update(['status' => 'cancelled']);

        // Hoàn lại kho
        foreach ($sellerOrder->items as $item) {
            if ($item->variant) {
                $item->variant->increment('quantity', $item->quantity);
            } elseif ($item->product) {
                $item->product->increment('quantity', $item->quantity);
            }
        }

        // Recalc Order tổng
        $this->recalculateParentOrder($sellerOrder->order);

        return back()->with('success', 'Đã hủy đơn hàng!');
    }

    /**
     * Buyer xác nhận đã nhận hàng (1 SellerOrder)
     */
    public function confirm(SellerOrder $sellerOrder)
    {
        // Kiểm tra quyền
        if ($sellerOrder->order->buyer_id !== Auth::id()) {
            abort(403);
        }

        if ($sellerOrder->status !== 'shipping') {
            return back()->with('error', 'Không thể xác nhận đơn ở trạng thái này!');
        }

        $sellerOrder->update(['status' => 'completed']);

        // Recalc Order tổng
        $this->recalculateParentOrder($sellerOrder->order);

        return back()->with('success', 'Đã xác nhận nhận hàng!');
    }

    /**
     * Seller: Danh sách SellerOrder của mình
     */
    public function sellerOrders(Request $request)
    {
        $query = SellerOrder::with(['order.buyer', 'items.product'])
            ->where('seller_id', Auth::id())
            ->latest();

        // Filter theo status
        $status = $request->input('status', 'all');
        if ($status === 'shipping') {
            $query->whereIn('status', ['preparing', 'shipping']);
        } elseif ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $sellerOrders = $query->paginate(10)->withQueryString();

        // ✅ ĐỔI VIEW
        return view('seller.orders.index', compact('sellerOrders'));
    }

    /**
     * Seller: Chi tiết SellerOrder
     */
    public function showSellerOrder(SellerOrder $sellerOrder)
    {
        if ($sellerOrder->seller_id !== Auth::id() && $sellerOrder->order->buyer_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem đơn hàng này!');
        }

        $sellerOrder->load([
            'order.buyer',
            'order.shippingAddress',
            'items.product.images',
            'shipment',
        ]);

        // ✅ ĐỔI VIEW
        return view('seller.orders.show', compact('sellerOrder'));
    }

    /**
     * Seller: Cập nhật trạng thái
     */
    public function updateStatus(Request $request, SellerOrder $sellerOrder)
    {
        if ($sellerOrder->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền cập nhật đơn hàng này!');
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,shipping,completed,cancelled,refunded',
        ]);

        $oldStatus = $sellerOrder->status;
        $newStatus = $request->status;

        $sellerOrder->update(['status' => $newStatus]);

        // ✅ GHI LOG VÀO ORDER_STATUS_HISTORIES
        if ($oldStatus !== $newStatus) {
            \App\Models\OrderStatusHistory::create([
                'order_id'   => $sellerOrder->order_id,
                'changed_by' => Auth::id(),
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note'       => $this->getStatusNote($newStatus),
            ]);
        }

        // Recalc Order tổng
        $this->recalculateParentOrder($sellerOrder->order);

        return back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    /**
     * Note cho mỗi status
     */
    private function getStatusNote(string $status): string
    {
        return match ($status) {
            'confirmed'  => 'Người bán đã xác nhận đơn hàng',
            'preparing'  => 'Người bán đang chuẩn bị hàng',
            'shipping'   => 'Đơn hàng đang được giao',
            'completed'  => 'Đơn hàng đã giao thành công',
            'cancelled'  => 'Đơn hàng đã bị hủy',
            'refunded'   => 'Đơn hàng đã được hoàn tiền',
            default      => 'Cập nhật trạng thái',
        };
    }
    
    /**
     * Tính lại status của Order tổng dựa trên các SellerOrder
     */
    private function recalculateParentOrder(Order $order): void
    {
        $statuses = $order->sellerOrders()->pluck('status')->toArray();
        if (empty($statuses)) return;

        $counts = array_count_values($statuses);
        $total = count($statuses);

        $newStatus = match (true) {
            // Tất cả cancelled/refunded → cancelled
            (($counts['cancelled'] ?? 0) + ($counts['refunded'] ?? 0)) === $total => 'cancelled',

            // Tất cả completed → completed
            ($counts['completed'] ?? 0) === $total => 'completed',

            // Có ít nhất 1 shipping → shipping
            ($counts['shipping'] ?? 0) > 0 => 'shipping',

            // Có ít nhất 1 preparing → processing
            ($counts['preparing'] ?? 0) > 0 => 'processing',

            // Có ít nhất 1 confirmed → processing
            ($counts['confirmed'] ?? 0) > 0 => 'processing',

            // Còn lại → pending
            default => 'pending',
        };

        if ($order->status !== $newStatus) {
            $order->update(['status' => $newStatus]);
        }
    }
}
