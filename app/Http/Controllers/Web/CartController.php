<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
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
            $price = $item->variant?->price ?? ($item->product?->price ?? 0);
            return $price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'totalAmount'));
    }

    public function store(Request $request, Product $product)
    {
        // Middleware auth đã check login — không cần Auth::check()

        // 1. Kiểm tra sản phẩm khả dụng
        if ($product->status !== 'active') {
            return back()->with('error', 'Sản phẩm không khả dụng!');
        }

        // 2. Không mua sản phẩm của chính mình
        if ($product->seller_id === Auth::id()) {
            return back()->with('error', 'Bạn không thể mua sản phẩm của chính mình!');
        }

        // 3. Quantity hợp lệ
        $quantity = max(1, (int) $request->input('quantity', 1));

        // 4. Check tồn kho product
        if ($product->quantity < $quantity) {
            return back()->with('error', 'Sản phẩm chỉ còn ' . $product->quantity . ' trong kho!');
        }

        // 5. Check variant (nếu có)
        $variantId = $request->input('variant_id');
        if ($variantId) {
            $variant = ProductVariant::find($variantId);

            if (! $variant || $variant->product_id !== $product->id) {
                return back()->with('error', 'Biến thể không hợp lệ!');
            }

            if ($variant->quantity < $quantity) {
                return back()->with('error', 'Biến thể chỉ còn ' . $variant->quantity . ' trong kho!');
            }
        }

        // 6. Tìm cart item hiện có
        $existingItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('variant_id', $variantId)
            ->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $quantity;

            // Check tồn kho lại (nếu cộng dồn vượt quá)
            if ($product->quantity < $newQuantity) {
                return back()->with('error',
                    'Bạn đã có ' . $existingItem->quantity . ' sản phẩm trong giỏ. ' .
                    'Sản phẩm chỉ còn ' . $product->quantity . ' trong kho!'
                );
            }

            $existingItem->update(['quantity' => $newQuantity]);
            $cartItem = $existingItem;
        } else {
            $cartItem = CartItem::create([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
                'variant_id' => $variantId,
                'quantity'   => $quantity,
            ]);
        }

        // 7. Mua ngay → chuyển checkout
        if ($request->boolean('buy_now')) {
            session(['checkout_items' => [$cartItem->id]]);
            return redirect()->route('checkout.index')->with('success', 'Tiến hành thanh toán!');
        }

        return back()->with('success', 'Đã thêm vào giỏ hàng!');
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

        $product = $cartItem->product;
        if (! $product) {
            return back()->with('error', 'Sản phẩm không còn tồn tại!');
        }

        // ✅ FIX: Check tồn kho
        if ($request->quantity > $product->quantity) {
            return back()->with('error', 'Sản phẩm chỉ còn ' . $product->quantity . ' trong kho!');
        }

        // Check variant tồn kho (nếu có)
        if ($cartItem->variant_id) {
            $variant = $cartItem->variant;
            if ($variant && $request->quantity > $variant->quantity) {
                return back()->with('error', 'Biến thể chỉ còn ' . $variant->quantity . ' trong kho!');
            }
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Giỏ hàng đã được cập nhật!');
    }

    public function destroy(CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa sản phẩm này!');
        }

        $cartItem->delete();

        return back()->with('success', 'Sản phẩm đã được xóa khỏi giỏ hàng!');
    }
}