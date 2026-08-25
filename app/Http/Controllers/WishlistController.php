<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $items = Wishlist::where('user_id', Auth::guard('api')->id())
            ->with(['product.images', 'product.category'])
            ->latest()
            ->paginate(12);

        return view('wishlist.index', compact('items'));
    }

    public function store(Product $product)
    {
        Wishlist::firstOrCreate([
            'user_id' => Auth::guard('api')->id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Đã thêm vào Yêu thích!');
    }

    public function destroy(Product $product)
    {
        Wishlist::where('user_id', Auth::guard('api')->id())
            ->where('product_id', $product->id)
            ->delete();

        return back()->with('success', 'Đã bỏ khỏi Yêu thích!');
    }
}