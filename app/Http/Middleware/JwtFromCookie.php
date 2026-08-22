<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Đọc JWT từ cookie "access_token" (thay vì header Authorization),
 * để Blade (trình duyệt) vẫn xác thực được bằng JWT mà không cần
 * người dùng tự gắn header thủ công.
 *
 * Gắn token vào $_SERVER trực tiếp (không chỉ $request->headers) để
 * đảm bảo mọi nơi đọc token qua Symfony HttpFoundation / PHP superglobal
 * đều thấy được, kể cả khi Guard được resolve từ container với instance
 * Request khác thời điểm.
 */
class JwtFromCookie
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->headers->has('Authorization')) {
            $token = $request->cookie('access_token');

            if ($token) {
                $bearer = 'Bearer ' . $token;

                // Gắn vào header của đối tượng Request (đủ cho hầu hết trường hợp)
                $request->headers->set('Authorization', $bearer);

                // Gắn thêm vào $_SERVER để chắc chắn, vì Symfony Request::headers
                // được nạp từ $_SERVER lúc khởi tạo — một số thư viện (kể cả
                // jwt-auth khi dùng Parser mặc định) đọc lại qua $request->server
                $request->server->set('HTTP_AUTHORIZATION', $bearer);
            }
        }

        // === DEBUG TẠM THỜI — XOÁ SAU KHI XÁC NHẬN HOẠT ĐỘNG ĐÚNG ===
        if ($request->is('my-products') || $request->is('products-create') || $request->is('products-*')) {
            \Log::info('=== JwtFromCookie DEBUG ===', [
                'url'                  => $request->fullUrl(),
                'cookie_access_token'  => $request->cookie('access_token') ? substr($request->cookie('access_token'), 0, 20) . '...' : 'KHÔNG CÓ',
                'header_authorization' => $request->header('Authorization') ? substr($request->header('Authorization'), 0, 27) . '...' : 'KHÔNG CÓ',
                'server_http_auth'     => $request->server->get('HTTP_AUTHORIZATION') ? 'CÓ' : 'KHÔNG CÓ',
                'auth_api_check'       => \Illuminate\Support\Facades\Auth::guard('api')->check() ? 'ĐÃ ĐĂNG NHẬP' : 'CHƯA ĐĂNG NHẬP',
            ]);
        }
        // === HẾT DEBUG ===

        return $next($request);
    }
}