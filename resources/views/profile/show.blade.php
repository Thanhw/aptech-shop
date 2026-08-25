@extends('layouts.app')
@section('title', 'Hồ sơ của tôi')

@section('content')
    @php
        $roleLabel = ['admin' => 'Quản trị viên', 'seller' => 'Người bán', 'user' => 'Người mua'][$user->role] ?? 'Người mua';
        $roleBadge = ['admin' => 'bg-purple-50 text-purple-700', 'seller' => 'bg-orange-50 text-orange-700', 'user' => 'bg-blue-50 text-blue-700'][$user->role] ?? 'bg-blue-50 text-blue-700';
    @endphp

    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <span class="w-20 h-20 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-3xl shrink-0">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-xl font-bold text-gray-800">{{ $user->name }}</h1>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $roleBadge }}">{{ $roleLabel }}</span>
                        @if($user->hasActiveVip())
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">⭐ VIP</span>
                        @endif
                    </div>
                    <div class="text-sm text-gray-400 mt-1">Tham gia từ {{ $user->created_at->format('d/m/Y') }}</div>
                </div>
                <button type="button" title="Giao diện demo — chưa xử lý"
                        class="bg-gray-200 text-gray-400 font-semibold text-sm px-5 py-2.5 rounded-full cursor-not-allowed shrink-0 w-fit">
                    Chỉnh sửa hồ sơ
                </button>
            </div>

            @if(!$user->hasActiveVip())
                <a href="{{ route('vip.index') }}"
                   class="mt-4 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50 border border-orange-200 rounded-lg px-4 py-3 hover:from-amber-100 hover:to-orange-100 transition-colors">
                    <span class="text-sm font-medium text-orange-700">⭐ Nâng cấp VIP để nhận nhiều đặc quyền hơn</span>
                    <span class="text-orange-600">→</span>
                </a>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <div class="text-sm font-semibold text-gray-700 mb-4">Thông tin liên hệ</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-gray-400 text-xs mb-1">Email</div>
                    <div class="text-gray-800 font-medium">{{ $user->email }}</div>
                </div>
                <div>
                    <div class="text-gray-400 text-xs mb-1">Số điện thoại</div>
                    <div class="text-gray-800 font-medium">{{ $user->phone ?: 'Chưa cập nhật' }}</div>
                </div>
                <div class="sm:col-span-2">
                    <div class="text-gray-400 text-xs mb-1">Địa chỉ</div>
                    <div class="text-gray-800 font-medium">{{ $user->address ?: 'Chưa cập nhật' }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <div class="text-sm font-semibold text-gray-700 mb-4">Lối tắt</div>

            @if($user->role === 'seller')
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                    <a href="{{ route('seller.dashboard') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">📊</span><span class="text-xs font-medium text-gray-700">Tổng quan</span>
                    </a>
                    <a href="{{ route('products.my') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">📦</span><span class="text-xs font-medium text-gray-700">Sản phẩm</span>
                    </a>
                    <a href="{{ route('seller.wallet') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">💰</span><span class="text-xs font-medium text-gray-700">Ví thanh toán</span>
                    </a>
                    <a href="{{ route('seller.customers') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">💬</span><span class="text-xs font-medium text-gray-700">Khách hàng</span>
                    </a>
                    <a href="{{ route('vip.index') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">⭐</span><span class="text-xs font-medium text-gray-700">Nâng cấp VIP</span>
                    </a>
                </div>
            @elseif($user->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 w-fit">
                    <span class="text-xl">🛠️</span><span class="text-sm font-medium text-gray-700">Trang quản trị</span>
                </a>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                    <a href="{{ route('buyer.dashboard') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">📊</span><span class="text-xs font-medium text-gray-700">Chi tiêu</span>
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">❤️</span><span class="text-xs font-medium text-gray-700">Yêu thích</span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">🛒</span><span class="text-xs font-medium text-gray-700">Giỏ hàng</span>
                    </a>
                    <a href="{{ route('orders.index') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">📦</span><span class="text-xs font-medium text-gray-700">Đơn mua</span>
                    </a>
                    <a href="{{ route('vip.index') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                        <span class="text-xl">⭐</span><span class="text-xs font-medium text-gray-700">Nâng cấp VIP</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection