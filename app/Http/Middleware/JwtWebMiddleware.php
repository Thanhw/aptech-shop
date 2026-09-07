<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class JwtWebMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Lấy token từ cookie
        $token = Cookie::get('access_token');

        if ($token) {
            try {
                // Set token vào request header
                $request->headers->set('Authorization', 'Bearer ' . $token);
                
                // Authenticate user
                if ($user = Auth::guard('api')->setToken($token)->user()) {
                    Auth::setUser($user);
                }
            } catch (\Exception $e) {
                // Token không hợp lệ, xóa cookie
                Cookie::queue(Cookie::forget('access_token'));
            }
        }

        return $next($request);
    }
}