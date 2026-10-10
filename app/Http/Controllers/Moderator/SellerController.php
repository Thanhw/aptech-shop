<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use App\Models\SellerProfile;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function index(Request $request)
    {
        $query = SellerProfile::with('user');

        $status = $request->input('status', 'pending');
        if ($status && $status !== 'all') {
            $query->where('seller_status', $status);
        }

        // Search theo tên shop hoặc username
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('shop_name', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q2) use ($search) {
                        $q2->where('username', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        $sellers = $query->latest()->paginate(20)->withQueryString();

        return view('moderator.sellers.index', compact('sellers', 'status'));
    }

    public function show(SellerProfile $seller)
    {
        $seller->load([
            'user.store',
            'products.images',       // ← load images để view render thumbnail
        ]);

        return view('moderator.sellers.show', compact('seller'));
    }

    public function approve(SellerProfile $seller)
    {
        $seller->update([
            'seller_status' => 'active',
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Đã duyệt người bán "' . $seller->shop_name . '"!');
    }

    public function reject(SellerProfile $seller)
    {
        $seller->update(['seller_status' => 'rejected']);

        return back()->with('success', 'Đã từ chối người bán "' . $seller->shop_name . '"!');
    }

    public function suspend(SellerProfile $seller)
    {
        if ($seller->seller_status !== 'active') {
            return back()->with('error', 'Chỉ có thể tạm khóa người bán đang hoạt động!');
        }

        $seller->update([
            'seller_status' => 'suspended',
        ]);

        // Tùy chọn: ẩn luôn toàn bộ sản phẩm của seller
        \App\Models\Product::where('seller_id', $seller->user_id)
            ->where('status', 'active')
            ->update(['status' => 'hidden']);

        return back()->with('success', 'Đã tạm khóa người bán "' . $seller->shop_name . '"!');
    }

    public function unsuspend(SellerProfile $seller)
    {
        if ($seller->seller_status !== 'suspended') {
            return back()->with('error', 'Chỉ có thể mở khóa người bán đang bị tạm khóa!');
        }

        $seller->update([
            'seller_status' => 'active',
        ]);

        return back()->with('success', 'Đã mở khóa người bán "' . $seller->shop_name . '"!');
    }
}
