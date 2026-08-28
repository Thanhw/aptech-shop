<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'seller:id,name,email']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('keyword')) {
            $query->where('title', 'like', '%' . $request->keyword . '%');
        }

        $products = $query->orderByDesc('created_at')->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Admin được sửa MỌI sản phẩm, kể cả của người khác — không kiểm tra user_id.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'category_id'        => 'required|exists:categories,id',
            'title'              => 'required|string|max:255',
            'description'        => 'nullable|string|max:255',
            'price'              => 'nullable|numeric',
            'rent_price_per_day' => 'nullable|numeric',
            'listing_type'       => 'required|in:sale,rent',
            'condition'          => 'nullable|string|max:255',
            'status'             => 'required|in:pending,active,sold,hidden',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(6);
        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Đã cập nhật sản phẩm');
    }

    /**
     * Duyệt nhanh sản phẩm (pending -> active)
     */
    public function approve($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => 'active']);

        return back()->with('success', 'Đã duyệt sản phẩm');
    }

    /**
     * Admin xóa MỌI sản phẩm, kể cả của người khác.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Đã xóa sản phẩm');
    }
}