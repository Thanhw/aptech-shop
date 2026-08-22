<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Trang chủ: ai cũng xem được danh sách sản phẩm đang active
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images'])
            ->where('status', 'active');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('keyword')) {
            $query->where('title', 'like', '%' . $request->keyword . '%');
        }

        $products = $query->orderByDesc('is_boosted')
            ->orderByDesc('created_at')
            ->paginate(12);

        $categories = Category::orderBy('name')->get();

        return view('home', compact('products', 'categories'));
    }

    /**
     * Chi tiết sản phẩm (public)
     */
    public function show($id)
    {
        $product = Product::with(['category', 'images', 'seller:id,name,phone,avatar'])
            ->findOrFail($id);

        $product->increment('views');

        return view('products.show', compact('product'));
    }

    /**
     * Danh sách sản phẩm CỦA TÔI (cần đăng nhập)
     */
    public function myProducts()
    {
        $products = Product::where('user_id', Auth::guard('api')->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('products.my', compact('products'));
    }

    /**
     * Form đăng sản phẩm mới (cần đăng nhập)
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string|max:255',
            'price'             => 'nullable|numeric',
            'rent_price_per_day'=> 'nullable|numeric',
            'listing_type'      => 'required|in:sale,rent',
            'condition'         => 'nullable|string|max:255',
        ]);

        $product = Product::create([
            'user_id'            => Auth::guard('api')->id(),
            'category_id'        => $data['category_id'],
            'title'              => $data['title'],
            'slug'               => Str::slug($data['title']) . '-' . Str::random(6),
            'description'        => $data['description'] ?? null,
            'price'              => $data['price'] ?? null,
            'rent_price_per_day' => $data['rent_price_per_day'] ?? null,
            'listing_type'       => $data['listing_type'],
            'condition'          => $data['condition'] ?? null,
            'status'             => 'pending', // chờ admin duyệt
        ]);

        return redirect()->route('products.my')
            ->with('success', 'Đăng sản phẩm thành công! Đang chờ duyệt.');
    }

    /**
     * Form sửa sản phẩm (chỉ chủ sở hữu)
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->authorizeOwner($product);

        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $this->authorizeOwner($product);

        $data = $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string|max:255',
            'price'             => 'nullable|numeric',
            'rent_price_per_day'=> 'nullable|numeric',
            'listing_type'      => 'required|in:sale,rent',
            'condition'         => 'nullable|string|max:255',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(6);
        $product->update($data);

        return redirect()->route('products.my')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $this->authorizeOwner($product);

        $product->delete();

        return redirect()->route('products.my')
            ->with('success', 'Đã xóa sản phẩm!');
    }

    /**
     * Chỉ chủ sở hữu (không phải admin) mới được sửa/xóa qua route này.
     * Admin dùng route riêng trong Admin\ProductController.
     */
    protected function authorizeOwner(Product $product)
    {
        if ($product->user_id !== Auth::guard('api')->id()) {
            abort(403, 'Bạn không có quyền thao tác trên sản phẩm này');
        }
    }
}