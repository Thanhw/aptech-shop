<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SellerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerProfileController extends Controller
{
    public function show()
    {
        $profile = SellerProfile::with(['user.products', 'user.store'])
            ->where('user_id', Auth::id())
            ->first();

        // Nếu chưa có profile, redirect đến trang đăng ký
        if (!$profile) {
            return redirect()->route('seller.profile.create')
                ->with('info', 'Bạn chưa đăng ký làm người bán!');
        }

        return view('seller.profile', compact('profile'));
    }

    public function create()
    {
        // Kiểm tra nếu đã có seller profile
        if (Auth::user()->sellerProfile) {
            return redirect()->route('seller.profile')
                ->with('info', 'Bạn đã có hồ sơ người bán!');
        }

        return view('seller.create-profile');
    }

    public function store(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'user_id' => Auth::id(),
            'shop_name' => $request->shop_name,
            'bio' => $request->bio,
            'seller_status' => 'pending',
        ];

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('seller-profiles', 'public');
        }

        SellerProfile::create($data);

        return redirect()->route('profile.show')
            ->with('success', 'Đăng ký người bán thành công! Vui lòng chờ admin duyệt.');
    }

    public function update(Request $request)
    {
        $profile = SellerProfile::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'shop_name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'shop_name' => $request->shop_name,
            'bio' => $request->bio,
        ];

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('seller-profiles', 'public');
        }

        $profile->update($data);

        return back()->with('success', 'Cập nhật hồ sơ thành công!');
    }
}