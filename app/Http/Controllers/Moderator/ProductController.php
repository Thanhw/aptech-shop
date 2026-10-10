<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['seller', 'category', 'images']);

        $status = $request->input('status', 'all');
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(20)->withQueryString();

        return view('moderator.products.index', compact('products', 'status'));
    }

    public function show(Product $product)
    {
        $product->load([
            'seller', 'store', 'category', 'images',
            'variants', 'tags', 'moderator',
        ]);

        return view('moderator.products.show', compact('product'));
    }

    public function approve(Product $product)
    {
        $product->update([
            'status'          => 'active',
            'published_at'    => now(),
            'moderator_id'    => Auth::id(),
            'moderated_at'    => now(),
            'moderation_note' => null,
        ]);

        return back()->with('success', 'Đã duyệt sản phẩm "' . $product->title . '"!');
    }

    public function reject(Product $product)
    {
        $product->update([
            'status'          => 'hidden',
            'moderator_id'    => Auth::id(),
            'moderated_at'    => now(),
            'moderation_note' => request('moderation_note', 'Không đạt tiêu chuẩn kiểm duyệt'),
        ]);

        return back()->with('success', 'Đã từ chối sản phẩm "' . $product->title . '"!');
    }

    public function hide(Product $product)
    {
        $product->update([
            'status'          => 'hidden',
            'moderator_id'    => Auth::id(),
            'moderated_at'    => now(),
            'moderation_note' => request('moderation_note', 'Bị ẩn bởi kiểm duyệt viên'),
        ]);

        return back()->with('success', 'Đã ẩn sản phẩm "' . $product->title . '"!');
    }

    public function restore(Product $product)
    {
        if ($product->status !== 'hidden') {
            return back()->with('error', 'Chỉ có thể mở lại sản phẩm đã bị ẩn!');
        }

        $product->update([
            'status'          => 'active',
            'published_at'    => $product->published_at ?? now(),
            'moderator_id'    => Auth::id(),
            'moderated_at'    => now(),
            'moderation_note' => null,
        ]);

        return back()->with('success', 'Đã mở lại sản phẩm "' . $product->title . '"!');
    }
}