<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerProfile;
use Illuminate\Http\Request;

class SellerProfileController extends Controller
{
    public function index(Request $request)
    {
        // Bỏ 'store' khỏi SellerProfile
        $query = SellerProfile::with(['user', 'user.store'])
            ->withCount(['products', 'sellerOrders']);

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('seller_status', $request->status);
        }

        $sellers = $query->latest()->paginate(20);

        return view('admin.sellers.index', compact('sellers'));
    }

    public function show(SellerProfile $sellerProfile)
    {
        $sellerProfile->load([
            'user',
            'user.store',  // ← Store thuộc User
            'products' => function ($query) {
                $query->latest()->take(20);
            },
            'products.images',
            'sellerOrders' => function ($query) {
                $query->latest()->take(20);
            },
            'sellerOrders.items',
        ]);

        return view('admin.sellers.show', compact('sellerProfile'));
    }

    public function approve(SellerProfile $sellerProfile)
    {
        $sellerProfile->update([
            'seller_status' => 'active',
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Đã duyệt người bán!');
    }

    public function reject(SellerProfile $sellerProfile)
    {
        $sellerProfile->update(['seller_status' => 'rejected']);

        return back()->with('success', 'Đã từ chối người bán!');
    }

    public function suspend(SellerProfile $sellerProfile)
    {
        $sellerProfile->update(['seller_status' => 'suspended']);

        return back()->with('success', 'Đã tạm khóa người bán!');
    }
}