<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  // ← THÊM DÒNG NÀY

class ProductImageController extends Controller
{
    public function index(Product $product)
    {
        // Kiểm tra quyền
        if ($product->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem ảnh sản phẩm này!');
        }

        $images = ProductImage::where('product_id', $product->id)
            ->orderBy('sort_order')
            ->get();

        return view('products.images.index', compact('product', 'images'));
    }

    public function store(Request $request, Product $product)
    {
        // Kiểm tra quyền
        if ($product->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền thêm ảnh cho sản phẩm này!');
        }

        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $sortOrder = ProductImage::where('product_id', $product->id)->max('sort_order') ?? 0;
        $hasPrimary = ProductImage::where('product_id', $product->id)
            ->where('is_primary', true)
            ->exists();

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('products', 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'path' => $path,
                'alt_text' => $product->title . ' - Ảnh ' . ($sortOrder + $index + 1),
                'sort_order' => $sortOrder + $index + 1,
                'is_primary' => !$hasPrimary && $sortOrder === 0 && $index === 0,
            ]);
        }

        return back()->with('success', 'Thêm ảnh thành công!');
    }

    public function setPrimary(Product $product, ProductImage $image)
    {
        // Kiểm tra quyền
        if ($product->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền thay đổi ảnh chính!');
        }

        // Kiểm tra ảnh thuộc về sản phẩm
        if ($image->product_id !== $product->id) {
            abort(403, 'Ảnh không thuộc về sản phẩm này!');
        }

        // Bỏ primary tất cả ảnh
        $product->images()->update(['is_primary' => false]);

        // Set primary cho ảnh này
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Đã đặt ảnh chính!');
    }

    public function destroy(Product $product, ProductImage $image)
    {
        // Kiểm tra quyền
        if ($product->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa ảnh này!');
        }

        // Kiểm tra ảnh thuộc về sản phẩm
        if ($image->product_id !== $product->id) {
            abort(403, 'Ảnh không thuộc về sản phẩm này!');
        }

        // Xóa file
        if (\Storage::disk('public')->exists($image->path)) {
            \Storage::disk('public')->delete($image->path);
        }

        $wasPrimary = $image->is_primary;
        $image->delete();

        // Nếu xóa ảnh chính, đặt ảnh đầu tiên làm ảnh chính
        if ($wasPrimary) {
            $firstImage = ProductImage::where('product_id', $product->id)
                ->orderBy('sort_order')
                ->first();
            
            if ($firstImage) {
                $firstImage->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Đã xóa ảnh!');
    }
}