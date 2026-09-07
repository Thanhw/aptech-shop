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
            ->distinct()
            ->pluck('location_province')
            ->filter()
            ->values();

        $categories = Category::where('status', 'active')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        $query = Product::with(['images', 'category', 'seller'])
            ->where('status', 'active');

        $query->search($request->keyword);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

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

        $products = $query->paginate(20);

        return view('home', compact('products', 'categories', 'provinces'));
    }
}
