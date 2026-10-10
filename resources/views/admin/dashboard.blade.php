@extends('layouts.app')
@section('title', 'Tổng quan - Quản trị')

@section('content')
@php
    $currentUser = Auth::user();

    // Stats
    $totalUsers    = \App\Models\User::count();
    $totalSellers  = \App\Models\SellerProfile::where('seller_status', 'active')->count();
    $totalProducts = \App\Models\Product::count();
    $totalStores   = \App\Models\Store::count();
    $totalOrders   = \App\Models\Order::count();
    $totalRevenue  = \App\Models\Order::where('payment_status', 'paid')->sum('total_amount');
    $pendingReports = \App\Models\Report::where('status', 'pending')->count();
    $pendingProducts = \App\Models\Product::where('status', 'pending')->count();

    $recentOrders = \App\Models\Order::with(['buyer'])
        ->latest()
        ->take(8)
        ->get();

    $recentUsers = \App\Models\User::where('role', 'user')
        ->latest()
        ->take(8)
        ->get();
@endphp

<div class="flex min-h-screen bg-gray-50">
    {{-- ==================== SIDEBAR ==================== --}}
    <aside class="w-64 bg-white border-r border-gray-200 shrink-0 hidden lg:block">
        {{-- Brand --}}
        <div class="h-16 px-5 flex items-center border-b border-gray-200">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <span class="text-base font-bold text-gray-800">Admin Panel</span>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="p-3 space-y-0.5">
            @php
                $menus = [
                    ['route' => 'admin.dashboard',       'icon' => 'dashboard', 'label' => 'Dashboard'],
                    ['route' => 'admin.users.index',     'icon' => 'users',     'label' => 'Người dùng'],
                    ['route' => 'admin.products.index',  'icon' => 'box',       'label' => 'Sản phẩm'],
                    ['route' => 'admin.categories.index','icon' => 'grid',      'label' => 'Danh mục'],
                    ['route' => 'admin.stores.index',    'icon' => 'store',     'label' => 'Cửa hàng'],
                    ['route' => 'admin.orders.index',    'icon' => 'cart',      'label' => 'Đơn hàng'],
                    ['route' => 'admin.sellers.index',   'icon' => 'badge',     'label' => 'Người bán'],
                    ['route' => 'admin.reports.index',   'icon' => 'flag',      'label' => 'Báo cáo'],
                    ['route' => 'admin.vip.index',       'icon' => 'star',      'label' => 'VIP'],
                    ['route' => 'admin.cashflow',        'icon' => 'dollar',    'label' => 'Cashflow'],
                ];
            @endphp

            @foreach($menus as $menu)
                @php $active = request()->routeIs($menu['route']); @endphp
                <a href="{{ route($menu['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ $active ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    @if($menu['icon'] === 'dashboard')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    @elseif($menu['icon'] === 'users')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    @elseif($menu['icon'] === 'box')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    @elseif($menu['icon'] === 'grid')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    @elseif($menu['icon'] === 'store')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    @elseif($menu['icon'] === 'cart')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    @elseif($menu['icon'] === 'badge')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    @elseif($menu['icon'] === 'flag')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                        </svg>
                    @elseif($menu['icon'] === 'star')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z"/>
                        </svg>
                    @elseif($menu['icon'] === 'dollar')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @endif
                    <span class="flex-1">{{ $menu['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </aside>

    {{-- ==================== MAIN CONTENT ==================== --}}
    <main class="flex-1 min-w-0 p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tổng quan hệ thống</h1>
                <p class="text-sm text-gray-500 mt-0.5">Xin chào, {{ $currentUser->username }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank"
                   class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-orange-600 px-3.5 py-2 rounded-lg hover:bg-orange-50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Xem trang chủ
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 text-sm text-red-600 hover:text-red-700 px-3.5 py-2 rounded-lg hover:bg-red-50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Đăng xuất
                    </button>
                </form>
            </div>
        </div>

        {{-- ==================== STATS GRID ==================== --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

            {{-- Total Users --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-lg bg-blue-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full uppercase">Users</span>
                </div>
                <div class="text-2xl font-bold text-gray-800">{{ number_format($totalUsers) }}</div>
                <div class="text-xs text-gray-500 mt-1">Tổng người dùng</div>
            </div>

            {{-- Total Sellers --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-lg bg-purple-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold text-purple-600 bg-purple-50 px-2 py-0.5 rounded-full uppercase">Sellers</span>
                </div>
                <div class="text-2xl font-bold text-gray-800">{{ number_format($totalSellers) }}</div>
                <div class="text-xs text-gray-500 mt-1">Người bán đang hoạt động</div>
            </div>

            {{-- Total Products --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-lg bg-emerald-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full uppercase">Products</span>
                </div>
                <div class="text-2xl font-bold text-gray-800">{{ number_format($totalProducts) }}</div>
                <div class="text-xs text-gray-500 mt-1">Tổng sản phẩm</div>
            </div>

            {{-- Total Stores --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-lg bg-amber-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full uppercase">Stores</span>
                </div>
                <div class="text-2xl font-bold text-gray-800">{{ number_format($totalStores) }}</div>
                <div class="text-xs text-gray-500 mt-1">Tổng cửa hàng</div>
            </div>

            {{-- Total Orders --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-lg bg-indigo-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full uppercase">Orders</span>
                </div>
                <div class="text-2xl font-bold text-gray-800">{{ number_format($totalOrders) }}</div>
                <div class="text-xs text-gray-500 mt-1">Tổng đơn hàng</div>
            </div>

            {{-- Revenue --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-lg bg-emerald-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full uppercase">Revenue</span>
                </div>
                <div class="text-2xl font-bold text-gray-800">{{ number_format(round($totalRevenue), 0, ',', '.') }}đ</div>
                <div class="text-xs text-gray-500 mt-1">Doanh thu (đã thanh toán)</div>
            </div>

            {{-- Pending Reports --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-lg bg-red-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold text-red-600 bg-red-50 px-2 py-0.5 rounded-full uppercase">Reports</span>
                </div>
                <div class="text-2xl font-bold text-gray-800">{{ number_format($pendingReports) }}</div>
                <div class="text-xs text-gray-500 mt-1">Báo cáo chờ xử lý</div>
            </div>

            {{-- Pending Products --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-lg bg-orange-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full uppercase">Pending</span>
                </div>
                <div class="text-2xl font-bold text-gray-800">{{ number_format($pendingProducts) }}</div>
                <div class="text-xs text-gray-500 mt-1">Sản phẩm chờ duyệt</div>
            </div>
        </div>

        {{-- ==================== 2 COLUMNS: Orders + Users ==================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Recent Orders --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-gray-800">Đơn hàng gần đây</h2>
                    </div>
                    <a href="{{ route('admin.orders.index') }}"
                       class="text-xs text-orange-600 hover:text-orange-700 font-medium">
                        Xem tất cả →
                    </a>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($recentOrders as $order)
                        @php
                            $statusMap = [
                                'pending'    => ['label' => 'Chờ xử lý',  'color' => 'text-amber-600 bg-amber-50'],
                                'processing' => ['label' => 'Đang xử lý', 'color' => 'text-blue-600 bg-blue-50'],
                                'shipping'   => ['label' => 'Đang giao',  'color' => 'text-purple-600 bg-purple-50'],
                                'completed'  => ['label' => 'Hoàn thành', 'color' => 'text-emerald-600 bg-emerald-50'],
                                'cancelled'  => ['label' => 'Đã hủy',     'color' => 'text-red-600 bg-red-50'],
                            ];
                            $s = $statusMap[$order->status] ?? ['label' => $order->status, 'color' => 'text-gray-600 bg-gray-50'];
                        @endphp

                        <a href="{{ route('admin.orders.show', $order->id) }}"
                           class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-gray-50 transition-colors">
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-gray-800 truncate">
                                    {{ $order->order_code }}
                                </div>
                                <div class="text-xs text-gray-400 mt-0.5">
                                    {{ $order->buyer->username ?? 'Khách' }}
                                    · {{ $order->created_at->diffForHumans(null, true) }}
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-sm font-bold text-red-600">
                                    {{ number_format(round($order->total_amount), 0, ',', '.') }}đ
                                </div>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $s['color'] }} mt-0.5 inline-block">
                                    {{ $s['label'] }}
                                </span>
                            </div>
                        </a>
                    @empty
                        <div class="px-5 py-10 text-center text-sm text-gray-500">
                            Chưa có đơn hàng nào
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Recent Users --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-sm font-bold text-gray-800">Người dùng mới</h2>
                    </div>
                    <a href="{{ route('admin.users.index') }}"
                       class="text-xs text-orange-600 hover:text-orange-700 font-medium">
                        Xem tất cả →
                    </a>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($recentUsers as $user)
                        <a href="{{ route('admin.users.show', $user->id) }}"
                           class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0 overflow-hidden">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->username }}" class="w-full h-full object-cover">
                                @else
                                    {{ mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1)) }}
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-800 truncate">{{ $user->username }}</div>
                                <div class="text-xs text-gray-400 truncate">{{ $user->email }}</div>
                            </div>
                            <span class="text-xs text-gray-400 shrink-0">
                                {{ $user->created_at->diffForHumans(null, true) }}
                            </span>
                        </a>
                    @empty
                        <div class="px-5 py-10 text-center text-sm text-gray-500">
                            Chưa có người dùng nào
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </main>
</div>
@endsection