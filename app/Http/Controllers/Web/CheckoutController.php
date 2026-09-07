<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SellerOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Lấy selected items từ request
        $selectedItems = $request->input('selected_items', []);

        // Nếu không có từ request, lấy từ session
        if (empty($selectedItems)) {
            $selectedItems = session('checkout_items', []);
        }

        // Lưu vào session
        if (!empty($selectedItems)) {
            session(['checkout_items' => $selectedItems]);
        }

        // Lấy cart items
        if (!empty($selectedItems)) {
            $cartItems = CartItem::where('user_id', $user->id)
                ->whereIn('id', $selectedItems)
                ->with(['product.images', 'variant'])
                ->get();
        } else {
            $cartItems = CartItem::where('user_id', $user->id)
                ->with(['product.images', 'variant'])
                ->get();
        }

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        // Tính tổng tiền
        $totalAmount = $cartItems->sum(function ($item) {
            $price = $item->variant ? $item->variant->price : ($item->product->price ?? 0);
            return $price * $item->quantity;
        });

        // Lấy địa chỉ mặc định
        $defaultAddress = $user->addresses()->where('is_default', true)->first();

        return view('checkout.index', compact('cartItems', 'totalAmount', 'defaultAddress'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_address_id' => 'required|exists:user_addresses,id',
            'payment_method' => 'required|in:cod,bank_transfer,wallet,vnpay,momo,zalopay',
            'buyer_note' => 'nullable|string',
        ]);

        $user = Auth::user();

        // Lấy selected items từ session
        $selectedItems = session('checkout_items', []);

        // Lấy cart items theo selected
        if (!empty($selectedItems)) {
            $cartItems = CartItem::with(['product', 'variant'])
                ->where('user_id', $user->id)
                ->whereIn('id', $selectedItems)
                ->get();
        } else {
            $cartItems = CartItem::with(['product', 'variant'])
                ->where('user_id', $user->id)
                ->get();
        }

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        DB::beginTransaction();

        try {
            // Tính tổng tiền
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * ($item->variant ? $item->variant->price : $item->product->price);
            });

            // Xác định payment_status dựa vào payment_method
            $paymentStatus = 'unpaid'; // Mặc định là chưa thanh toán
            
            // Tạo order
            $order = Order::create([
                'order_code' => 'ORD-' . strtoupper(Str::random(10)),
                'buyer_id' => $user->id,
                'shipping_address_id' => $request->shipping_address_id,
                'subtotal' => $subtotal,
                'shipping_fee' => 0,
                'discount_amount' => 0,
                'total_amount' => $subtotal,
                'payment_method' => $request->payment_method,
                'payment_status' => $paymentStatus,  // ← 'unpaid' thay vì 'pending'
                'status' => 'pending',  // ← 'pending' là đúng cho order status
                'buyer_note' => $request->buyer_note,
            ]);

            // Nhóm sản phẩm theo seller
            $itemsBySeller = $cartItems->groupBy('product.seller_id');

            foreach ($itemsBySeller as $sellerId => $items) {
                $sellerSubtotal = $items->sum(function ($item) {
                    return $item->quantity * ($item->variant ? $item->variant->price : $item->product->price);
                });

                $sellerOrder = SellerOrder::create([
                    'order_id' => $order->id,
                    'seller_id' => $sellerId,
                    'subtotal' => $sellerSubtotal,
                    'shipping_fee' => 0,
                    'commission_fee' => 0,
                    'total_amount' => $sellerSubtotal,
                    'status' => 'pending',  // ← 'pending' là đúng cho seller order status
                ]);

                foreach ($items as $item) {
                    $price = $item->variant ? $item->variant->price : $item->product->price;

                    OrderItem::create([
                        'seller_order_id' => $sellerOrder->id,
                        'product_id' => $item->product_id,
                        'variant_id' => $item->variant_id,
                        'product_title' => $item->product->title,
                        'variant_name' => $item->variant ? $item->variant->name : null,
                        'quantity' => $item->quantity,
                        'unit_price' => $price,
                        'subtotal' => $price * $item->quantity,
                    ]);

                    // Giảm số lượng sản phẩm
                    if ($item->variant) {
                        $item->variant->decrement('quantity', $item->quantity);
                    } else {
                        $item->product->decrement('quantity', $item->quantity);
                    }
                }
            }

            // Xóa cart items đã thanh toán
            if (!empty($selectedItems)) {
                CartItem::where('user_id', $user->id)
                    ->whereIn('id', $selectedItems)
                    ->delete();
            } else {
                CartItem::where('user_id', $user->id)->delete();
            }

            // Xóa session checkout_items
            session()->forget('checkout_items');

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}