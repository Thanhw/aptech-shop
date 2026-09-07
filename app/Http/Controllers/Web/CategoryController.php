<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Hiển thị danh sách danh mục
     */
    public function index()
    {
        $categories = Category::where('status', 'active')
            ->whereNull('parent_id')
            ->withCount(['products' => function ($query) {
                $query->where('status', 'active');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Hiển thị sản phẩm theo danh mục
     */
    public function show(Request $request, Category $category)
    {
        $query = Product::with(['images', 'seller', 'store'])
            ->where('category_id', $category->id)
            ->where('status', 'active');

        // Tìm kiếm - Dùng scope search()
        $query->search($request->keyword);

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

        // Nếu có sort đặc biệt, dùng reorder() để bỏ sắp xếp mặc định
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

        return view('categories.show', compact('category', 'products'));
    }
}
