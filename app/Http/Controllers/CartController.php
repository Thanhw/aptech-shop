<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    const COMMISSION_PERCENT = 5;

    public function index()
    {
        $items = CartItem::where('user_id', Auth::guard('api')->id())
            ->with(['product.images', 'product.category'])
            ->latest()
            ->get();

        $subtotal = $items->sum(fn($item) => $item->product->final_price ?? 0);

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function store(Product $product)
    {
        if ($product->listing_type !== 'sale') {
            return back()->with('error', 'Sản phẩm cho thuê vui lòng liên hệ trực tiếp người bán.');
        }

        if ($product->user_id === Auth::guard('api')->id()) {
            return back()->with('error', 'Bạn không thể mua sản phẩm của chính mình.');
        }

        if ($product->status !== 'active') {
            return back()->with('error', 'Sản phẩm này hiện không còn khả dụng.');
        }

        CartItem::firstOrCreate([
            'user_id' => Auth::guard('api')->id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    public function destroy(Product $product)
    {
        CartItem::where('user_id', Auth::guard('api')->id())
            ->where('product_id', $product->id)
            ->delete();

        return back()->with('success', 'Đã xóa khỏi giỏ hàng!');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'method' => 'required|in:cod,bank_transfer',
        ]);

        $buyerId = Auth::guard('api')->id();
        $items = CartItem::where('user_id', $buyerId)->with('product')->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Giỏ hàng đang trống.');
        }

        DB::transaction(function () use ($items, $buyerId, $request) {
            foreach ($items as $item) {
                $product = $item->product;

                if (!$product || $product->status !== 'active') {
                    continue;
                }

                $amount = $product->final_price ?? $product->price;
                $commission = round($amount * self::COMMISSION_PERCENT / 100, 2);

                $order = Order::create([
                    'buyer_id'       => $buyerId,
                    'seller_id'      => $product->user_id,
                    'product_id'     => $product->id,
                    'type'           => 'buy',   // orders.type enum: ['buy','rent']
                    'status'         => 'paid',  // orders.status enum: ['pending','paid','completed','cancelled']
                    'total_amount'   => $amount,
                    'commission_fee' => $commission,
                ]);

                Payment::create([
                    'order_id' => $order->id,
                    'amount'   => $amount,
                    'method'   => $request->method,
                    'status'   => 'success', // payments.status enum: ['pending','success','failed']
                    'paid_at'  => now(),
                ]);

                $product->update(['status' => 'sold']);
            }

            CartItem::where('user_id', $buyerId)->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Thanh toán thành công! (giả lập)');
    }
}