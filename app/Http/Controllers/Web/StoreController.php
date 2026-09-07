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
    public function index()
    {
        $stores = Store::where('status', 'active')
            ->withCount(['products' => function ($query) {
                $query->where('status', 'active');
            }])
            ->orderByDesc('rating_avg')
            ->paginate(20);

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

        // Lấy sản phẩm của cửa hàng
        $products = Product::with(['images', 'category'])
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
