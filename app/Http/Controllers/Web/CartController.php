<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with(['product.images', 'variant'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalAmount = $cartItems->sum(function ($item) {
            $price = $item->variant ? $item->variant->price : ($item->product->price ?? 0);
            return $price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'totalAmount'));
    }

    public function store(Request $request, Product $product)
    {
        // Kiểm tra sản phẩm có khả dụng không
        if ($product->status !== 'active') {
            return back()->with('error', 'Sản phẩm không khả dụng!');
        }
        
        // Kiểm tra không mua sản phẩm của chính mình
        if ($product->seller_id === Auth::id()) {
            return back()->with('error', 'Bạn không thể mua sản phẩm của chính mình!');
        }
        
        // Lấy quantity (mặc định 1)
        $quantity = $request->input('quantity', 1);
        
        // Kiểm tra quantity hợp lệ
        if ($quantity < 1) {
            $quantity = 1;
        }
        
        // Kiểm tra tồn kho
        if ($product->quantity < $quantity) {
            return back()->with('error', 'Số lượng sản phẩm không đủ!');
        }

        $existingItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('variant_id', $request->variant_id)
            ->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $quantity;
            
            // Kiểm tra tổng số lượng không vượt quá tồn kho
            if ($product->quantity < $newQuantity) {
                return back()->with('error', 'Số lượng sản phẩm không đủ!');
            }
            
            $existingItem->update([
                'quantity' => $newQuantity
            ]);
            
            $cartItem = $existingItem;
        } else {
            $cartItem = CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'variant_id' => $request->variant_id,
                'quantity' => $quantity,
            ]);
        }

        // Nếu là "Mua ngay" → Chỉ thanh toán sản phẩm này
        if ($request->has('buy_now') && $request->buy_now == 1) {
            // Lưu ID của cart item này vào session
            session(['checkout_items' => [$cartItem->id]]);
            
            return redirect()->route('checkout.index')
                ->with('success', 'Tiến hành thanh toán sản phẩm!');
        }

        return redirect()->route('cart.index')
            ->with('success', 'Sản phẩm đã được thêm vào giỏ hàng!');
    }


    public function update(Request $request, CartItem $cartItem)
    {
        // Kiểm tra quyền sở hữu
        if ($cartItem->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền cập nhật giỏ hàng này!');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Giỏ hàng đã được cập nhật!');
    }

    public function destroy(CartItem $cartItem)
    {
        // Kiểm tra quyền sở hữu
        if ($cartItem->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa sản phẩm này!');
        }

        $cartItem->delete();

        return back()->with('success', 'Sản phẩm đã được xóa khỏi giỏ hàng!');
    }
}
