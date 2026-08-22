<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Aptech Shop')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, Segoe UI, Roboto, sans-serif; margin:0; background:#f5f6f8; color:#222; }
        header { background:#1c2733; color:#fff; padding:14px 24px; display:flex; justify-content:space-between; align-items:center; }
        header a { color:#fff; text-decoration:none; margin-left:16px; }
        header .brand { font-weight:700; font-size:20px; margin-left:0; }
        .container { max-width:1100px; margin:24px auto; padding:0 16px; }
        .alert { padding:10px 14px; border-radius:6px; margin-bottom:16px; }
        .alert-success { background:#e3fcef; color:#0a7a41; border:1px solid #b7f2d2; }
        .alert-error { background:#fdecea; color:#a3231a; border:1px solid #f6c1bb; }
        .btn { display:inline-block; padding:8px 14px; border-radius:6px; border:none; cursor:pointer; text-decoration:none; font-size:14px; }
        .btn-primary { background:#2563eb; color:#fff; }
        .btn-danger { background:#dc2626; color:#fff; }
        .btn-secondary { background:#e5e7eb; color:#111; }
        .card { background:#fff; border-radius:8px; padding:16px; box-shadow:0 1px 3px rgba(0,0,0,.08); }
        .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:16px; }
        table { width:100%; border-collapse:collapse; background:#fff; }
        th, td { padding:10px 12px; border-bottom:1px solid #eee; text-align:left; font-size:14px; }
        input, select, textarea { width:100%; padding:8px; border:1px solid #ccc; border-radius:6px; margin-top:4px; margin-bottom:12px; }
        label { font-weight:600; font-size:14px; }
        .badge { display:inline-block; padding:2px 8px; border-radius:12px; font-size:12px; }
        .badge-pending { background:#fef3c7; color:#92400e; }
        .badge-active { background:#dcfce7; color:#166534; }
        .badge-sold { background:#e0e7ff; color:#3730a3; }
        .badge-hidden { background:#f3f4f6; color:#6b7280; }
    </style>
</head>
<body>
<header>
    <div>
        <a href="{{ route('home') }}" class="brand">🛒 Aptech Shop</a>
    </div>
    <nav>
        <a href="{{ route('home') }}">Trang chủ</a>
        @auth('api')
            <a href="{{ route('products.my') }}">Sản phẩm của tôi</a>
            <a href="{{ route('products.create') }}">+ Đăng sản phẩm</a>
            @if(auth('api')->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Trang quản trị</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">Đăng xuất ({{ auth('api')->user()->name }})</a>
            </form>
        @else
            <a href="{{ route('login') }}">Đăng nhập</a>
            <a href="{{ route('register') }}">Đăng ký</a>
        @endauth
    </nav>
</header>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>