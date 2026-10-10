<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $provinces = Product::whereNotNull('location_province')
            ->where('location_province', '!=', '')
            ->where('status', 'active')
            ->distinct()
            ->pluck('location_province')
            ->filter()
            ->values();

        $categories = Category::where('status', 'active')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        // Query chung
        $query = Product::with([
            'images',
            'category',
            'seller',
            'promotions' => function ($q) {
                $q->where('status', 'active')
                    ->where('start_at', '<=', now())
                    ->where('end_at', '>=', now());
            }
        ])
            ->where('status', 'active');

        // Tìm kiếm
        $query->search($request->keyword);

        // Lọc theo category (bao gồm cả category con nếu là parent)
        if ($request->filled('category_id')) {
            $categoryId = $request->category_id;

            // Lấy tất cả ID con của category này (nếu là parent)
            $childIds = Category::where('parent_id', $categoryId)->pluck('id')->toArray();

            if (!empty($childIds)) {
                // Là category cha → lọc cả cha + con
                $query->whereIn('category_id', array_merge([$categoryId], $childIds));
            } else {
                // Là category con → lọc chính nó
                $query->where('category_id', $categoryId);
            }
        }

        // Lọc theo province
        if ($request->filled('province')) {
            $query->where('location_province', $request->province);
        }

        // ✅ TIN ƯU TIÊN - Query riêng, độc lập với sort và phân trang
        $boostedQuery = Product::with([
            'images',
            'category',
            'seller',
            'promotions' => function ($q) {
                $q->where('status', 'active')
                    ->where('start_at', '<=', now())
                    ->where('end_at', '>=', now());
            }
        ])
            ->where('status', 'active')
            ->where(function ($q) {
                // Có boost hoặc có promotion active
                $q->where(function ($q2) {
                    $q2->where('is_boosted', true)
                        ->where('boosted_until', '>', now());
                })
                    ->orWhereHas('promotions', function ($q3) {
                        $q3->where('status', 'active')
                            ->where('start_at', '<=', now())
                            ->where('end_at', '>=', now());
                    });
            });

        // Áp dụng filter cho Tin ưu tiên
        if ($request->filled('keyword')) {
            $boostedQuery->search($request->keyword);
        }
        if ($request->filled('category_id')) {
            $categoryId = $request->category_id;
            $childIds = Category::where('parent_id', $categoryId)->pluck('id')->toArray();

            if (!empty($childIds)) {
                $boostedQuery->whereIn('category_id', array_merge([$categoryId], $childIds));
            } else {
                $boostedQuery->where('category_id', $categoryId);
            }
        }
        if ($request->filled('province')) {
            $boostedQuery->where('location_province', $request->province);
        }

        $boostedProducts = $boostedQuery
            ->orderByDesc('is_boosted')
            ->orderByDesc('boosted_until')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // Sắp xếp sản phẩm theo sort
        $sort = $request->input('sort', 'newest');

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc')->orderByDesc('created_at');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc')->orderByDesc('created_at');
                break;
            case 'views':
                $query->orderByDesc('views')->orderByDesc('created_at');
                break;
            case 'newest':
            default:
                $query->orderByRaw('CASE WHEN EXISTS (
                    SELECT 1 FROM user_vips 
                    WHERE user_vips.user_id = products.seller_id 
                    AND user_vips.status = "active" 
                    AND user_vips.end_date > NOW()
                ) THEN 0 ELSE 1 END')
                    ->orderByRaw('CASE WHEN is_boosted = 1 AND boosted_until > NOW() THEN 0 ELSE 1 END')
                    ->orderByDesc('created_at');
                break;
        }

        $products = $query->paginate(20);

        return view('home', compact('products', 'boostedProducts', 'categories', 'provinces'));
    }

    public function searchSuggest(Request $request)
    {
        $keyword = trim($request->input('q', ''));

        if (strlen($keyword) < 1) {
            return response()->json([
                'products' => [],
                'categories' => [],
            ]);
        }

        try {
            // Lấy sản phẩm gợi ý
            $products = Product::where('status', 'active')
                ->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', '%' . $keyword . '%')
                        ->orWhere('description', 'like', '%' . $keyword . '%');
                })
                ->with('images')
                ->limit(6)
                ->get(['id', 'title', 'price']);

            // Lấy danh mục gợi ý
            $categories = Category::where('status', 'active')
                ->where('name', 'like', '%' . $keyword . '%')
                ->limit(4)
                ->get(['id', 'name', 'icon']);

            return response()->json([
                'products' => $products->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'title' => $p->title,
                        'price' => number_format($p->price, 0, ',', '.') . 'đ',
                        'image' => $p->images->first()
                            ? asset('storage/' . $p->images->first()->path)
                            : null,
                        'url' => route('products.show', $p->id),
                    ];
                }),
                'categories' => $categories->map(function ($c) {
                    return [
                        'id' => $c->id,
                        'name' => $c->name,
                        'icon' => $c->icon
                            ? asset('storage/' . $c->icon)
                            : null,
                        'url' => route('home', ['category_id' => $c->id]),
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'products' => [],
                'categories' => [],
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
