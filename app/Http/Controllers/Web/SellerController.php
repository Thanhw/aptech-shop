<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    public function dashboard()
    {
        $sellerId = Auth::id();

        $totalProducts = Product::where('seller_id', $sellerId)->count();
        $totalOrders = SellerOrder::where('seller_id', $sellerId)->count();
        $totalRevenue = SellerOrder::where('seller_id', $sellerId)
            ->whereIn('status', ['delivered'])
            ->sum('total_amount');
        $pendingOrders = SellerOrder::where('seller_id', $sellerId)
            ->where('status', 'pending')
            ->count();

        $recentProducts = Product::where('seller_id', $sellerId)
            ->latest()
            ->take(5)
            ->get();

        $recentOrders = SellerOrder::with(['order.buyer', 'items.product'])
            ->where('seller_id', $sellerId)
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'recentProducts',
            'recentOrders'
        ));
    }

    public function createStore()
    {
        if (Auth::user()->store) {
            return redirect()->route('seller.dashboard')
                ->with('info', 'Bạn đã có cửa hàng!');
        }

        return view('seller.create-store');
    }

    public function storeStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'user_id' => Auth::id(),
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(6),
            'description' => $request->description,
            'status' => 'active',
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('stores', 'public');
        }

        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('stores', 'public');
        }

        Store::create($data);

        return redirect()->route('seller.dashboard')
            ->with('success', 'Tạo cửa hàng thành công!');
    }

    public function wallet()
    {
        $wallet = Auth::user()->wallet;
        $transactions = $wallet ? $wallet->transactions()->latest()->paginate(20) : collect();

        return view('seller.wallet', compact('wallet', 'transactions'));
    }

    public function customers()
    {
        $customers = Order::with('buyer')
            ->whereHas('sellerOrders', function ($query) {
                $query->where('seller_id', Auth::id());
            })
            ->get()
            ->pluck('buyer')
            ->unique('id');

        return view('seller.customers', compact('customers'));
    }


    /**
     * Form chỉnh sửa cửa hàng
     */
    public function editStore()
    {
        $user = Auth::user();
        $store = $user->store;

        if (!$store) {
            return redirect()->route('seller.store.create')
                ->with('info', 'Bạn cần tạo cửa hàng trước!');
        }

        return view('seller.edit-store', compact('store'));
    }

    /**
     * Cập nhật thông tin cửa hàng
     */
    public function updateStore(Request $request)
    {
        $user = Auth::user();
        $store = $user->store;

        if (!$store) {
            abort(404, 'Cửa hàng không tồn tại!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Upload logo mới
        if ($request->hasFile('logo')) {
            // Xóa logo cũ
            if ($store->logo && \Storage::disk('public')->exists($store->logo)) {
                \Storage::disk('public')->delete($store->logo);
            }
            $validated['logo'] = $request->file('logo')->store('stores/logos', 'public');
        }

        // Upload banner mới
        if ($request->hasFile('banner')) {
            // Xóa banner cũ
            if ($store->banner && \Storage::disk('public')->exists($store->banner)) {
                \Storage::disk('public')->delete($store->banner);
            }
            $validated['banner'] = $request->file('banner')->store('stores/banners', 'public');
        }

        // Cập nhật slug nếu đổi tên
        if ($store->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(6);
        }

        $store->update($validated);

        return back()->with('success', 'Cập nhật cửa hàng thành công!');
    }

    /**
     * Xóa logo
     */
    public function deleteLogo()
    {
        $store = Auth::user()->store;

        if (!$store) {
            abort(404);
        }

        if ($store->logo && \Storage::disk('public')->exists($store->logo)) {
            \Storage::disk('public')->delete($store->logo);
        }

        $store->update(['logo' => null]);

        return back()->with('success', 'Đã xóa logo!');
    }

    /**
     * Xóa banner
     */
    public function deleteBanner()
    {
        $store = Auth::user()->store;

        if (!$store) {
            abort(404);
        }

        if ($store->banner && \Storage::disk('public')->exists($store->banner)) {
            \Storage::disk('public')->delete($store->banner);
        }

        $store->update(['banner' => null]);

        return back()->with('success', 'Đã xóa ảnh bìa!');
    }
}
