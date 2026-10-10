<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ModeratorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập!');
        }

        $user = Auth::user();

        // Cho phép cả moderator và admin
        if (! in_array($user->role, ['moderator', 'admin'])) {
            abort(403, 'Bạn không có quyền truy cập trang kiểm duyệt!');
        }

        return $next($request);
    }
}