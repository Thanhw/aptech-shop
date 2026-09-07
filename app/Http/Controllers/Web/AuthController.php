<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:30',
            'become_seller' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'user',
            'status' => 'active',
        ]);

        // Nếu chọn trở thành người bán
        if ($request->has('become_seller')) {
            $user->sellerProfile()->create([
                'seller_status' => 'pending'
            ]);
        }

        // Tạo wallet
        $user->wallet()->create([
            'balance' => 0,
            'status' => 'active'
        ]);

        // QUAN TRỌNG: Login user vào session
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Đăng ký thành công!');
    }
    
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['email' => 'Email hoặc mật khẩu không đúng'])
                ->withInput($request->only('email'));
        }

        if ($user->status !== 'active') {
            $statusMessages = [
                'suspended' => 'Tài khoản của bạn đã bị tạm khóa.',
                'banned' => 'Tài khoản của bạn đã bị khóa vĩnh viễn.',
                'pending' => 'Tài khoản của bạn đang chờ xét duyệt.',
            ];
            $message = $statusMessages[$user->status] ?? 'Tài khoản không thể đăng nhập.';

            return back()
                ->withErrors(['email' => $message])
                ->withInput($request->only('email'));
        }

        // QUAN TRỌNG: Login user vào session
        Auth::login($user);
        $request->session()->regenerate();

        // Cập nhật last_login_at
        $user->update(['last_login_at' => now()]);

        return redirect()->intended(route('home'))
            ->with('success', 'Đăng nhập thành công!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Đã đăng xuất thành công!');
    }
}