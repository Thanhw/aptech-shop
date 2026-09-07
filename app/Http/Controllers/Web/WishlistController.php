<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with(['product.images', 'product.category', 'product.seller'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);  // ← Dùng paginate() thay vì get()

        return view('wishlist.index', compact('wishlists'));
    }

    public function store(Request $request, Product $product)
    {
        // Kiểm tra sản phẩm tồn tại và active
        if ($product->status !== 'active') {
            return back()->with('error', 'Sản phẩm không khả dụng!');
        }

        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();

        if (!$exists) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ]);

            return back()->with('success', 'Đã thêm vào danh sách yêu thích!');
        }

        return back()->with('info', 'Sản phẩm đã có trong danh sách yêu thích!');
    }

    public function destroy(Wishlist $wishlist)
    {
        // Kiểm tra quyền xóa
        if ($wishlist->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa sản phẩm này!');
        }

        $wishlist->delete();

        return back()->with('success', 'Đã xóa khỏi danh sách yêu thích!');
    }
}