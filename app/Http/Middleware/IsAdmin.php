<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Lấy user từ web auth (đã được set bởi JwtWebMiddleware)
        $user = Auth::user() ?? Auth::guard('api')->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng đăng nhập!'
                ], 401);
            }

            return redirect()->route('login')
                ->with('error', 'Vui lòng đăng nhập!');
        }

        if ($user->role !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ quản trị viên mới được truy cập!'
                ], 403);
            }

            return redirect()->route('home')
                ->with('error', 'Chỉ quản trị viên mới được truy cập!');
        }

        return $next($request);
    }
}