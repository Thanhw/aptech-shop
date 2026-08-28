@extends('layouts.app')

@section('content')
    @php
        $adminActive = fn($routeName) => request()->routeIs($routeName) ? 'bg-orange-50 text-orange-600 font-semibold' : 'text-gray-600 hover:bg-gray-50';
    @endphp

    <div class="flex flex-col lg:flex-row gap-6">
        <aside class="w-full lg:w-60 shrink-0">
            <div class="bg-white rounded-xl border border-gray-100 p-3 sticky top-20">
                <div class="px-3 py-2 mb-1 text-xs font-semibold text-gray-400 uppercase tracking-wide">Quản trị</div>
                <nav class="flex flex-col gap-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $adminActive('admin.dashboard') }}">
                        <span>📊</span> Tổng quan
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $adminActive('admin.users.*') }}">
                        <span>👤</span> Người dùng
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $adminActive('admin.products.*') }}">
                        <span>📦</span> Sản phẩm
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $adminActive('admin.categories.*') }}">
                        <span>🗂️</span> Danh mục
                    </a>
                    <a href="{{ route('admin.cashflow') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $adminActive('admin.cashflow') }}">
                        <span>💰</span> Dòng tiền
                    </a>
                    <a href="{{ route('admin.vip') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $adminActive('admin.vip') }}">
                        <span>⭐</span> Gói VIP
                    </a>
                </nav>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            @yield('admin-content')
        </div>
    </div>
@endsection