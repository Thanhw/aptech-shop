<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JwtFromCookie
{
    public function handle(Request $request, Closure $next)
    {
        /*
         * Lấy JWT từ cookie access_token
         */
        $token = $request->cookie('access_token');

        if ($token) {
            $bearer = 'Bearer ' . $token;

            /*
             * Gắn JWT vào Authorization header
             */
            $request->headers->set(
                'Authorization',
                $bearer
            );

            /*
             * Gắn thêm vào server
             */
            $request->server->set(
                'HTTP_AUTHORIZATION',
                $bearer
            );
        }

        /*
         * Xác thực JWT và lấy user
         *
         * Nếu token hợp lệ, Laravel sẽ biết
         * user hiện tại là ai.
         */
        try {
            if ($token) {
                Auth::guard('api')->setToken($token);

                $user = Auth::guard('api')->user();

                /*
                 * Gắn user vào request
                 */
                if ($user) {
                    $request->setUserResolver(
                        fn () => $user
                    );
                }
            }
        } catch (\Exception $e) {
            /*
             * Token không hợp lệ hoặc hết hạn
             */
        }

        return $next($request);
    }
}