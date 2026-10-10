<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Hiển thị danh sách cửa hàng
     */
    public function index(Request $request)
    {
        $query = Store::where('status', 'active')
            ->with(['user'])
            ->withCount(['products' => function ($q) {
                $q->where('status', 'active');
            }]);

        // Sort
        switch ($request->sort) {
            case 'sales':
                $query->orderByDesc('total_sales');
                break;
            case 'products':
                $query->orderByDesc('products_count');
                break;
            case 'newest':
                $query->latest();
                break;
            default:
                $query->orderByDesc('rating_avg');
        }

        $stores = $query->paginate(20);

        return view('stores.index', compact('stores'));
    }

    /**
     * Hiển thị chi tiết cửa hàng
     */
    public function show(Store $store)
    {
        // Kiểm tra store active
        if ($store->status !== 'active') {
            abort(404, 'Cửa hàng không tồn tại hoặc đã bị khóa!');
        }

        // Load user và sellerProfile
        $user = $store->user()->with('sellerProfile')->first();

        if (!$user) {
            abort(404, 'Người bán không tồn tại!');
        }

        // ✅ Thêm 'promotions' vào with()
        $products = Product::with([
            'images',
            'category',
            'promotions' => function ($q) {
                $q->where('status', 'active')
                    ->where('start_at', '<=', now())
                    ->where('end_at', '>=', now());
            }
        ])
            ->where('store_id', $store->id)
            ->where('status', 'active')
            ->orderByRaw('CASE WHEN is_boosted = 1 AND boosted_until > NOW() THEN 0 ELSE 1 END')
            ->orderByDesc('is_boosted')
            ->orderByDesc('boosted_until')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('stores.show', compact('store', 'products'));
    }
}
