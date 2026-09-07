<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductVariantController extends Controller
{
    public function index(Product $product)
    {
        $this->authorize('update', $product);

        $variants = ProductVariant::where('product_id', $product->id)->get();

        return view('products.variants.index', compact('product', 'variants'));
    }

    public function create(Product $product)
    {
        $this->authorize('update', $product);

        return view('products.variants.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:product_variants',
            'price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price ?? $product->price,
            'quantity' => $request->quantity,
            'status' => $request->status,
        ]);

        return redirect()->route('products.variants.index', $product)
            ->with('success', 'Thêm biến thể thành công!');
    }

    public function edit(Product $product, ProductVariant $variant)
    {
        $this->authorize('update', $product);

        return view('products.variants.edit', compact('product', 'variant'));
    }

    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        $this->authorize('update', $product);

        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:product_variants,sku,' . $variant->id,
            'price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $variant->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'status' => $request->status,
        ]);

        return redirect()->route('products.variants.index', $product)
            ->with('success', 'Cập nhật biến thể thành công!');
    }

    public function destroy(Product $product, ProductVariant $variant)
    {
        $this->authorize('update', $product);

        $variant->delete();

        return back()->with('success', 'Xóa biến thể thành công!');
    }
}