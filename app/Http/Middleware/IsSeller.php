<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsSeller
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user() ?? Auth::guard('api')->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Vui lòng đăng nhập!'], 401);
            }
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập!');
        }

        // Kiểm tra có seller profile không
        if (!$user->sellerProfile) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Bạn chưa đăng ký làm người bán!'], 403);
            }
            return redirect()->route('seller.profile.create')
                ->with('error', 'Bạn chưa đăng ký làm người bán!');
        }

        // Kiểm tra trạng thái seller
        if ($user->sellerProfile->seller_status !== 'active') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tài khoản người bán chưa được duyệt!'], 403);
            }
            return redirect()->route('seller.profile')
                ->with('error', 'Tài khoản người bán của bạn chưa được duyệt!');
        }

        return $next($request);
    }
}