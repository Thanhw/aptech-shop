<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware NHẸ chạy trên MỌI request (kể cả trang public như "/").
 * Chỉ gắn header Authorization từ cookie nếu có — KHÔNG redirect,
 * KHÔNG bắt buộc đăng nhập. Dùng để Blade layout (navbar) có thể gọi
 * @auth('api') và hiển thị đúng trạng thái đăng nhập ở mọi trang.
 *
 * Việc BẮT BUỘC đăng nhập (redirect nếu chưa login) do middleware
 * JwtFromCookie đảm nhiệm riêng, chỉ áp cho các route cần bảo vệ.
 */
class AttachJwtHeader
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->headers->has('Authorization')) {
            $token = $request->cookie('access_token');
            if ($token) {
                $request->headers->set('Authorization', 'Bearer ' . $token);
            }
        }

        return $next($request);
    }
}
