<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class JwtAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        // Lấy token từ cookie hoặc header
        $token = $request->bearerToken() ?? Cookie::get('access_token') ?? session('access_token');

        if (!$token) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Vui lòng đăng nhập!'], 401);
            }
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập!');
        }

        try {
            // Set token vào request
            $request->headers->set('Authorization', 'Bearer ' . $token);
            
            // Authenticate user
            $user = Auth::guard('api')->setToken($token)->authenticate();

            if (!$user) {
                throw new \Exception('User not found');
            }

            // Set user cho web auth
            Auth::setUser($user);

        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return redirect()->route('login')->with('error', 'Phiên đăng nhập đã hết hạn!');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập!');
        }

        return $next($request);
    }
}