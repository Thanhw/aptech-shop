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

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $products = $query->orderByDesc('is_boosted')
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $provinces = $this->provinces();

        return view('home', compact('products', 'categories', 'provinces'));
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
     * Danh sách sản phẩm CỦA TÔI — trang "Quản lý sản phẩm".
     * GIAO DIỆN DEMO: dùng dữ liệu mẫu viết sẵn trong view, không query DB thật.
     */
    public function myProducts(Request $request)
    {
        return view('products.my');
    }

    /**
     * Form đăng sản phẩm mới (cần đăng nhập)
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $provinces = $this->provinces();
        return view('products.create', compact('categories', 'provinces'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'        => 'required|exists:categories,id',
            'title'               => 'required|string|max:255',
            'description'         => 'nullable|string|max:255',
            'price'               => 'nullable|numeric',
            'discount_percent'    => 'nullable|integer|min:1|max:90',
            'rent_price_per_day'  => 'nullable|numeric',
            'listing_type'        => 'required|in:sale,rent',
            'condition'           => 'nullable|string|max:255',
            'city'                => 'nullable|string|max:100',
        ]);

        $product = Product::create([
            'user_id'            => Auth::guard('api')->id(),
            'category_id'        => $data['category_id'],
            'title'              => $data['title'],
            'slug'               => Str::slug($data['title']) . '-' . Str::random(6),
            'description'        => $data['description'] ?? null,
            'price'              => $data['price'] ?? null,
            'discount_percent'   => $data['listing_type'] === 'sale' ? ($data['discount_percent'] ?? null) : null,
            'rent_price_per_day' => $data['rent_price_per_day'] ?? null,
            'listing_type'       => $data['listing_type'],
            'condition'          => $data['condition'] ?? null,
            'city'               => $data['city'] ?? null,
            'status'             => 'pending',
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
        $provinces = $this->provinces();
        return view('products.edit', compact('product', 'categories', 'provinces'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $this->authorizeOwner($product);

        $data = $request->validate([
            'category_id'        => 'required|exists:categories,id',
            'title'               => 'required|string|max:255',
            'description'         => 'nullable|string|max:255',
            'price'               => 'nullable|numeric',
            'discount_percent'    => 'nullable|integer|min:1|max:90',
            'rent_price_per_day'  => 'nullable|numeric',
            'listing_type'        => 'required|in:sale,rent',
            'condition'           => 'nullable|string|max:255',
            'city'                => 'nullable|string|max:100',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(6);
        $data['discount_percent'] = $data['listing_type'] === 'sale' ? ($data['discount_percent'] ?? null) : null;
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

    protected function authorizeOwner(Product $product)
    {
        if ($product->user_id !== Auth::guard('api')->id()) {
            abort(403, 'Bạn không có quyền thao tác trên sản phẩm này');
        }
    }

    private function provinces(): array
    {
        return [
            'An Giang', 'Bắc Ninh', 'Cao Bằng', 'Cà Mau', 'Gia Lai', 'Hà Tĩnh',
            'Hưng Yên', 'Khánh Hòa', 'Lai Châu', 'Lào Cai', 'Lâm Đồng', 'Lạng Sơn',
            'Nghệ An', 'Ninh Bình', 'Phú Thọ', 'Quảng Ngãi', 'Quảng Ninh', 'Quảng Trị',
            'Sơn La', 'Thanh Hóa', 'Cần Thơ', 'Huế', 'Hà Nội', 'Hải Phòng',
            'Hồ Chí Minh', 'Đà Nẵng', 'Thái Nguyên', 'Tuyên Quang', 'Tây Ninh',
            'Vĩnh Long', 'Điện Biên', 'Đắk Lắk', 'Đồng Nai', 'Đồng Tháp',
        ];
    }
}