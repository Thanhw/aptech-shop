<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with([
            'images',
            'category',
            'seller',
            'store',
            'promotions' => function ($q) {
                $q->where('status', 'active')
                    ->where('start_at', '<=', now())
                    ->where('end_at', '>=', now());
            }
        ])
            ->where('status', 'active');

        // Tìm kiếm - Dùng scope search()
        $query->search($request->keyword);

        // Lọc theo danh mục
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Lọc theo giá
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Lọc theo tình trạng
        if ($request->filled('condition')) {
            $query->where('condition_type', $request->condition);
        }

        // Lọc theo địa điểm
        if ($request->filled('province')) {
            $query->where('location_province', $request->province);
        }

        // Sắp xếp: VIP trước → Boost tiếp → Mới nhất
        $query->orderByRaw('CASE WHEN EXISTS (
        SELECT 1 FROM user_vips 
        WHERE user_vips.user_id = products.seller_id 
        AND user_vips.status = "active" 
        AND user_vips.end_date > NOW()
    ) THEN 0 ELSE 1 END')
            ->boostedFirst()
            ->orderByDesc('created_at');

        // Sau đó mới áp dụng sắp xếp theo yêu cầu
        if ($request->sort === 'price_asc') {
            $query->reorder()->orderBy('price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->reorder()->orderBy('price', 'desc');
        } elseif ($request->sort === 'views') {
            $query->reorder()->orderBy('views', 'desc');
        } elseif ($request->sort === 'newest') {
            $query->reorder()->orderByDesc('created_at');
        }

        $products = $query->paginate(20);
        $categories = Category::where('status', 'active')->whereNull('parent_id')->get();

        // ✅ LẤY DANH SÁCH TỈNH THÀNH CÓ SẢN PHẨM
        $provinces = Product::whereNotNull('location_province')
            ->where('location_province', '!=', '')
            ->where('status', 'active')
            ->distinct()
            ->pluck('location_province')
            ->filter()
            ->values();

        return view('products.index', compact('products', 'categories', 'provinces'));
    }

    public function show(Product $product)
    {
        $product->increment('views');

        // Load reviews đã publish
        $product->load([
            'images',
            'category',
            'seller',
            'store',
            'variants',
            'tags',
            'reviews' => function ($q) {
                $q->where('status', 'published')
                    ->with('user')
                    ->latest();
            }
        ]);

        // ✅ KIỂM TRA USER CÓ THỂ ĐÁNH GIÁ KHÔNG
        $canReview = false;
        $reviewableOrderItem = null;

        if (Auth::check()) {
            $canReview = $product->canBeReviewedBy(Auth::id());
            if ($canReview) {
                $reviewableOrderItem = $product->getReviewableOrderItem(Auth::id());
            }
        }

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->with('images')
            ->take(10)
            ->get();

        $sellerProducts = Product::where('seller_id', $product->seller_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->with('images')
            ->take(8)
            ->get();

        return view('products.show', compact(
            'product',
            'relatedProducts',
            'sellerProducts',
            'canReview',
            'reviewableOrderItem'
        ));
    }

    /**
     * Danh sách sản phẩm của người bán
     */
    public function myProducts(Request $request)
    {
        $query = Product::with(['images', 'category'])
            ->where('seller_id', Auth::id());

        // Lọc theo trạng thái
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(20);

        return view('products.my', compact('products'));  // ← SỬA Ở ĐÂY
    }

    /**
     * Form tạo sản phẩm mới
     */
    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Lưu sản phẩm mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'condition_type' => 'required|in:new,like_new,used_good,used_fair',
            'listing_type' => 'required|in:fixed_price,negotiable',
            'quantity' => 'required|integer|min:1',
            'location_province' => 'nullable|string|max:100',
            'location_district' => 'nullable|string|max:100',
            'location_ward' => 'nullable|string|max:100',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['seller_id'] = Auth::id();
        $validated['store_id'] = Auth::user()->store->id ?? null;
        $validated['slug'] = Str::slug($request->title) . '-' . Str::random(6);
        $validated['status'] = 'pending';
        $validated['views'] = 0;

        $product = Product::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'alt_text' => $request->title . ' - Ảnh ' . ($index + 1),
                    'sort_order' => $index,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('seller.products.index')
            ->with('success', 'Sản phẩm đã được đăng! Đang chờ admin duyệt.');
    }

    /**
     * Form chỉnh sửa sản phẩm
     */
    public function edit(Product $product)
    {
        // Kiểm tra quyền
        if ($product->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền sửa sản phẩm này!');
        }

        $categories = Category::where('status', 'active')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Cập nhật sản phẩm
     */
    public function update(Request $request, Product $product)
    {
        // Kiểm tra quyền
        if ($product->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền sửa sản phẩm này!');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'condition_type' => 'required|in:new,like_new,used_good,used_fair',
            'listing_type' => 'required|in:fixed_price,negotiable',
            'quantity' => 'required|integer|min:1',
            'location_province' => 'nullable|string|max:100',
            'location_district' => 'nullable|string|max:100',
            'location_ward' => 'nullable|string|max:100',
            'status' => 'required|in:draft,pending,active,sold,expired,hidden',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product->update($validated);

        // Xử lý upload ảnh mới
        if ($request->hasFile('images')) {
            $sortOrder = $product->images()->max('sort_order') ?? 0;
            $hasPrimary = $product->images()->where('is_primary', true)->exists();

            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'alt_text' => $product->title . ' - Ảnh ' . ($sortOrder + $index + 1),
                    'sort_order' => $sortOrder + $index + 1,
                    'is_primary' => !$hasPrimary && $sortOrder === 0 && $index === 0,
                ]);

                $hasPrimary = true;
            }
        }

        return redirect()->route('seller.products.edit', $product)
            ->with('success', 'Sản phẩm đã được cập nhật!');
    }

    /**
     * Xóa sản phẩm
     */
    public function destroy(Product $product)
    {
        // Kiểm tra quyền
        if ($product->seller_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa sản phẩm này!');
        }

        $product->delete();

        return redirect()->route('seller.products.index')
            ->with('success', 'Sản phẩm đã được xóa!');
    }
}
