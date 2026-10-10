<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Bỏ 'shipments' khỏi Order, thêm vào SellerOrder
        $query = Order::with(['buyer', 'sellerOrders.seller', 'sellerOrders.shipment', 'payments'])
            ->withSum('sellerOrders', 'total_amount');

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhereHas('buyer', function ($buyerQuery) use ($search) {
                        $buyerQuery->where('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Lọc theo phương thức thanh toán
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load([
            'buyer',
            'shippingAddress',
            'sellerOrders.seller',
            'sellerOrders.items.product',
            'sellerOrders.shipment',  // ← Shipment thuộc SellerOrder
            'payments',
            'statusHistories.changedBy',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        // Enum đúng cho orders.status
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipping,completed,cancelled,refunded',
            'note' => 'nullable|string',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update(['status' => $newStatus]);

        // Ghi lại lịch sử
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'changed_by' => Auth::id(),
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'note' => $request->note,
        ]);

        // Cập nhật trạng thái các seller orders
        if (in_array($newStatus, ['cancelled', 'refunded', 'completed'])) {
            $order->sellerOrders()->update(['status' => $newStatus]);
        }

        // Hoàn lại số lượng khi hủy
        if ($newStatus === 'cancelled') {
            foreach ($order->sellerOrders as $sellerOrder) {
                foreach ($sellerOrder->items as $item) {
                    if ($item->variant) {
                        $item->variant->increment('quantity', $item->quantity);
                    } elseif ($item->product) {
                        $item->product->increment('quantity', $item->quantity);
                    }
                }
            }
        }

        return back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    public function cancel(Order $order)
    {
        $oldStatus = $order->status;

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

        OrderStatusHistory::create([
            'order_id'   => $order->id,
            'changed_by' => Auth::id(),
            'old_status' => $oldStatus,
            'new_status' => 'cancelled',
            'note'       => 'Hủy bởi admin',
        ]);

        return back()->with('success', 'Đã hủy đơn hàng!');
    }
    
    public function refund(Order $order)
    {
        // Hoàn tiền về ví
        if ($order->payment_status === 'paid') {
            $buyer = $order->buyer;
            $wallet = $buyer->wallet;

            if ($wallet) {
                $balanceBefore = (float) $wallet->balance;
                $wallet->increment('balance', $order->total_amount);

                $wallet->transactions()->create([
                    'type' => 'refund',
                    'amount' => (float) $order->total_amount,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceBefore + (float) $order->total_amount,
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'description' => 'Hoàn tiền đơn hàng ' . $order->order_code,
                    'status' => 'completed',
                ]);
            }
        }

        $order->update([
            'status' => 'refunded',
            'payment_status' => 'refunded',
        ]);

        $order->sellerOrders()->update(['status' => 'refunded']);

        return back()->with('success', 'Đã hoàn tiền đơn hàng!');
    }
}
