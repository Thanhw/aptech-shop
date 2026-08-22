<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'user',
            'phone'    => $data['phone'] ?? null,
            'address'  => $data['address'] ?? null,
        ]);

        $token = Auth::guard('api')->login($user);

        return redirect('/')
            ->with('success', 'Đăng ký thành công!')
            ->withCookie($this->tokenCookie($token));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email hoặc mật khẩu không đúng'])
                ->withInput($request->only('email'));
        }

        return redirect()->intended('/')
            ->with('success', 'Đăng nhập thành công!')
            ->withCookie($this->tokenCookie($token));
    }

    public function logout(Request $request)
    {
        Auth::guard('api')->logout();

        return redirect('/')
            ->with('success', 'Đã đăng xuất')
            ->withCookie(cookie()->forget('access_token'));
    }

    /**
     * Tạo cookie chứa JWT (httpOnly để JS không đọc được, chống XSS lấy cắp token)
     */
    protected function tokenCookie(string $token)
    {
        $ttlMinutes = Auth::guard('api')->factory()->getTTL(); // phút
        return cookie(
            'access_token',
            $token,
            $ttlMinutes,
            '/',
            null,
            false,  // secure: true nếu chạy https
            true    // httpOnly
        );
    }
}