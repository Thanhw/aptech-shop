<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load(['addresses', 'bankAccounts', 'wallet', 'sellerProfile', 'store']);
        $hasActiveVip = $user->hasActiveVip();

        return view('profile.show', compact('user', 'hasActiveVip'));
    }

    /**
     * Hiển thị form chỉnh sửa hồ sơ
     */
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    /**
     * Cập nhật hồ sơ — có upload avatar
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'username'      => 'required|string|max:100|unique:users,username,' . $user->id,
            'email'         => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'         => 'nullable|string|max:30',
            'full_name'     => 'nullable|string|max:255',
            'gender'        => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date|before:today|after:1900-01-01',
            'address'       => 'nullable|string|max:500',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'cover_image'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $data = [
            'username'      => $validated['username'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'] ?? null,
            'full_name'     => $validated['full_name'] ?? null,
            'gender'        => $validated['gender'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'address'       => $validated['address'] ?? null,
        ];

        // XÓA ẢNH BÌA
        if ($request->input('remove_cover') === '1') {
            if ($user->cover_image && Storage::disk('public')->exists($user->cover_image)) {
                Storage::disk('public')->delete($user->cover_image);
            }
            $data['cover_image'] = null;
        }

        // AVATAR
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            if ($file->isValid()) {
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $ext = $file->getClientOriginalExtension();
                $filename = 'avatar-' . $user->id . '-' . Str::random(10) . '.' . $ext;
                $data['avatar'] = $file->storeAs('avatars/users', $filename, 'public');
            }
        }

        // COVER IMAGE
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            if ($file->isValid()) {
                if ($user->cover_image && Storage::disk('public')->exists($user->cover_image)) {
                    Storage::disk('public')->delete($user->cover_image);
                }
                $ext = $file->getClientOriginalExtension();
                $filename = 'cover-' . $user->id . '-' . Str::random(10) . '.' . $ext;
                $data['cover_image'] = $file->storeAs('covers/users', $filename, 'public');
            }
        }

        $user->update($data);

        return redirect()->route('profile.show')->with('success', 'Cập nhật hồ sơ thành công!');
    }

    /**
     * Đổi mật khẩu
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'new_password.required'     => 'Vui lòng nhập mật khẩu mới.',
            'new_password.min'          => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'new_password.confirmed'    => 'Xác nhận mật khẩu không khớp.',
        ]);

        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }

    public function becomeSeller()
    {
        $user = Auth::user();

        if ($user->sellerProfile) {
            return back()->with('info', 'Bạn đã là người bán hàng!');
        }

        $user->sellerProfile()->create([
            'seller_status' => 'pending',
        ]);

        return back()->with('success', 'Yêu cầu trở thành người bán đã được gửi!');
    }

    public function publicProfile(User $user)
    {
        if (Auth::check() && Auth::id() === $user->id) {
            return redirect()->route('profile.show');
        }

        $user->load(['sellerProfile', 'store']);

        $products = collect();
        if ($user->sellerProfile && $user->sellerProfile->seller_status === 'active') {
            $products = Product::where('seller_id', $user->id)
                ->where('status', 'active')
                ->with('images')
                ->take(12)
                ->get();
        }

        $reviews = Review::where('user_id', $user->id)
            ->where('status', 'published')
            ->with(['product.images'])
            ->latest()
            ->take(10)
            ->get();

        return view('profile.public', compact('user', 'products', 'reviews'));
    }
}
