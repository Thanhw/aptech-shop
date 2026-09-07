<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['seller', 'store', 'category', 'images'])
            ->withCount(['reviews', 'wishlists']);

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Lọc theo danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Lọc theo người bán
        if ($request->filled('seller_id')) {
            $query->where('seller_id', $request->seller_id);
        }

        $products = $query->latest()->paginate(20);
        $categories = Category::where('status', 'active')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load([
            'seller',
            'store',
            'category',
            'images',
            'variants',
            'tags',
            'reviews.user',
            'wishlists',
            'promotions',
        ]);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:draft,pending,active,sold,expired,hidden',  // ← SỬA ENUM ĐÚNG
        ]);

        $product->update($request->only([
            'title', 'category_id', 'price', 'quantity', 'status'
        ]));

        return redirect()->route('admin.products.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function approve(Product $product)
    {
        $product->update([
            'status' => 'active',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Đã duyệt sản phẩm!');
    }

    public function reject(Product $product)
    {
        $product->update(['status' => 'hidden']);

        return back()->with('success', 'Đã từ chối sản phẩm!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }
}