<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\StoreFollow;
use Illuminate\Support\Facades\Auth;

class StoreFollowController extends Controller
{
    public function index()
    {
        $follows = StoreFollow::with(['store'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('store-follows.index', compact('follows'));
    }

    /**
     * Theo dõi shop
     */
    public function store(Store $store)
    {
        if ($store->user_id === Auth::id()) {
            return back()->with('error', 'Bạn không thể theo dõi shop của chính mình!');
        }

        StoreFollow::firstOrCreate([
            'user_id' => Auth::id(),
            'store_id' => $store->id,
        ]);

        return back()->with('success', 'Đã theo dõi cửa hàng!');
    }

    /**
     * Bỏ theo dõi shop
     */
    public function destroy(Store $store)
    {
        StoreFollow::where('user_id', Auth::id())
            ->where('store_id', $store->id)
            ->delete();

        return back()->with('success', 'Đã bỏ theo dõi cửa hàng!');
    }
}