<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $query = Store::with(['user'])
            ->withCount(['products' => function ($q) {
                $q->where('status', 'active');
            }]);

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $stores = $query->latest()->paginate(20);

        return view('admin.stores.index', compact('stores'));
    }

    public function show(Store $store)
    {
        // Load user
        $store->load(['user']);
        
        // Đếm sản phẩm active
        $store->loadCount(['products' => function ($q) {
            $q->where('status', 'active');
        }]);

        // Lấy sản phẩm của store
        $products = Product::where('store_id', $store->id)
            ->where('status', 'active')
            ->with('images')
            ->latest()
            ->take(20)
            ->get();

        return view('admin.stores.show', compact('store', 'products'));
    }

    public function update(Request $request, Store $store)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $store->update($request->only(['name', 'description', 'status']));

        return back()->with('success', 'Cập nhật cửa hàng thành công!');
    }

    public function suspend(Store $store)
    {
        $store->update(['status' => 'suspended']);

        return back()->with('success', 'Đã tạm khóa cửa hàng!');
    }

    public function activate(Store $store)
    {
        $store->update(['status' => 'active']);

        return back()->with('success', 'Đã kích hoạt cửa hàng!');
    }

    public function destroy(Store $store)
    {
        // Kiểm tra có sản phẩm không
        if ($store->products()->exists()) {
            return back()->with('error', 'Không thể xóa cửa hàng có chứa sản phẩm!');
        }

        $store->delete();

        return redirect()->route('admin.stores.index')
            ->with('success', 'Xóa cửa hàng thành công!');
    }
}