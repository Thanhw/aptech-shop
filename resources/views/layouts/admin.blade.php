<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">
    {{-- Sidebar --}}
    <aside class="w-64 bg-gray-800 text-white flex-shrink-0 min-h-screen">
        <div class="p-4 border-b border-gray-700">
            <h1 class="text-xl font-bold">Admin Panel</h1>
        </div>
        <nav class="p-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.users.*') ? 'bg-gray-700' : '' }}">
                👥 Users
            </a>
            <a href="{{ route('admin.products.index') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.products.*') ? 'bg-gray-700' : '' }}">
                📦 Products
            </a>
            <a href="{{ route('admin.categories.index') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700' : '' }}">
                🗂️ Categories
            </a>
            <a href="{{ route('admin.stores.index') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.stores.*') ? 'bg-gray-700' : '' }}">
                🏪 Stores
            </a>
            <a href="{{ route('admin.orders.index') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-700' : '' }}">
                📋 Orders
            </a>
            <a href="{{ route('admin.sellers.index') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.sellers.*') ? 'bg-gray-700' : '' }}">
                🤝 Sellers
            </a>
            <a href="{{ route('admin.reports.index') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.reports.*') ? 'bg-gray-700' : '' }}">
                🚨 Reports
            </a>
            <a href="{{ route('admin.vip.index') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.vip.*') ? 'bg-gray-700' : '' }}">
                💎 VIP
            </a>
            <a href="{{ route('admin.cashflow') }}" 
               class="block px-4 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.cashflow') ? 'bg-gray-700' : '' }}">
                💰 Cashflow
            </a>
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 min-h-screen">
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
            <h2 class="text-xl font-semibold">@yield('title', 'Dashboard')</h2>
            <div class="flex items-center gap-4">
                <span>{{ Auth::user()->username ?? 'Admin' }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800">Đăng xuất</button>
                </form>
            </div>
        </header>
        
        <main class="p-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif
            
            @yield('content')
        </main>
    </div>
</body>
</html>