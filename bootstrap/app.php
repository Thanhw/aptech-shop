<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Chạy trên MỌI trang (kể cả public) — chỉ gắn header, không redirect.
        // Giúp navbar (@auth('api')) hiển thị đúng trạng thái ở mọi nơi.
        $middleware->web(append: [
            \App\Http\Middleware\AttachJwtHeader::class,
        ]);

        $middleware->alias([
            // Dùng cho các route BẮT BUỘC đăng nhập — tự xác thực và tự
            // redirect nếu chưa đăng nhập, không phụ thuộc auth:api mặc định.
            'jwt.web' => \App\Http\Middleware\JwtFromCookie::class,
            'admin'   => \App\Http\Middleware\IsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();