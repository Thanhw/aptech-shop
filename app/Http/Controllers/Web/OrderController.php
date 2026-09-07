<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SellerOrder;
use Illuminate\Http\Request;  // ← THÊM
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function myOrders()
    {
        $orders = Order::with(['sellerOrders.items.product', 'payments'])
            ->where('buyer_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Kiểm tra quyền xem đơn hàng
        if ($order->buyer_id !== Auth::id() && !$order->sellerOrders->contains('seller_id', Auth::id())) {
            abort(403, 'Bạn không có quyền xem đơn hàng này!');
        }

        $order->load(['buyer', 'shippingAddress', 'sellerOrders.items.product', 'sellerOrders.shipment', 'payments', 'statusHistories']);

        return view('orders.show', compact('order'));
    }

    public function sellerOrders()
    {
        $sellerOrders = SellerOrder::with(['order.buyer', 'items.product'])
            ->where('seller_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('orders.seller-orders', compact('sellerOrders'));
    }

    public function showSellerOrder(SellerOrder $sellerOrder)
    {
        // Kiểm tra quyền
        if ($sellerOrder->seller_id !== Auth::id() && $sellerOrder->order->buyer_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem đơn hàng này!');
        }

        $sellerOrder->load(['order.buyer', 'items.product', 'shipment']);

        return view('orders.seller-order-show', compact('sellerOrder'));
    }

    public function updateStatus(Request $request, SellerOrder $sellerOrder)
    {
        // Kiểm tra quyền
        if ($sellerOrder->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền cập nhật đơn hàng này!');
        }

        $request->validate([
            // Đúng enum trong migration seller_orders
            'status' => 'required|in:pending,confirmed,preparing,shipping,completed,cancelled,refunded',
        ]);

        $sellerOrder->update(['status' => $request->status]);

        // Nếu seller order completed, cập nhật order status
        if ($request->status === 'completed') {
            // Kiểm tra tất cả seller orders đã completed chưa
            $allCompleted = $sellerOrder->order->sellerOrders()
                ->where('status', '!=', 'completed')
                ->where('status', '!=', 'cancelled')
                ->doesntExist();
            
            if ($allCompleted) {
                $sellerOrder->order->update(['status' => 'completed']);
            }
        }

        return back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    public function cancel(Order $order)
    {
        // Kiểm tra quyền
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        // Chỉ cho hủy khi đang pending hoặc confirmed
        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Không thể hủy đơn hàng ở trạng thái này!');
        }

        $order->update(['status' => 'cancelled']);
        $order->sellerOrders()->update(['status' => 'cancelled']);

        // Hoàn lại số lượng sản phẩm
        foreach ($order->sellerOrders as $sellerOrder) {
            foreach ($sellerOrder->items as $item) {
                if ($item->variant) {
                    $item->variant->increment('quantity', $item->quantity);
                } elseif ($item->product) {
                    $item->product->increment('quantity', $item->quantity);
                }
            }
        }

        return back()->with('success', 'Đã hủy đơn hàng!');
    }

    public function confirm(Order $order)
    {
        // Kiểm tra quyền
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'shipping') {
            return back()->with('error', 'Không thể xác nhận đơn hàng này!');
        }

        $order->update(['status' => 'completed']);
        $order->sellerOrders()->update(['status' => 'completed']);

        return back()->with('success', 'Đã xác nhận nhận hàng!');
    }
}