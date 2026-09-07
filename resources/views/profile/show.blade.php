@extends('layouts.app')
@section('title', 'Hồ sơ của tôi')

@section('content')
@php
$roleLabels = [
'admin' => 'Quản trị viên',
'moderator' => 'Kiểm duyệt viên',
'user' => 'Người dùng',
];
$roleBadges = [
'admin' => 'bg-purple-50 text-purple-700',
'moderator' => 'bg-yellow-50 text-yellow-700',
'user' => 'bg-blue-50 text-blue-700',
];
$roleLabel = $roleLabels[$user->role] ?? 'Người dùng';
$roleBadge = $roleBadges[$user->role] ?? 'bg-blue-50 text-blue-700';

$hasActiveVip = $user->vipSubscriptions()
->where('status', 'active')
->where('end_date', '>', now())
->exists();
@endphp

<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-xl border border-gray-100 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <span class="w-20 h-20 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-3xl shrink-0">
                {{ mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1)) }}
            </span>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="text-xl font-bold text-gray-800">{{ $user->username }}</h1>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $roleBadge }}">{{ $roleLabel }}</span>
                    @if($hasActiveVip)
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">⭐ VIP</span>
                    @endif
                </div>
                <div class="text-sm text-gray-400 mt-1">Tham gia từ {{ $user->created_at->format('d/m/Y') }}</div>
            </div>
            <a href="{{ route('profile.show') }}"
                class="bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-5 py-2.5 rounded-full shrink-0 w-fit">
                Chỉnh sửa hồ sơ
            </a>
        </div>

        @if(!$hasActiveVip)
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
                @if($user->email_verified_at)
                <span class="text-xs text-green-600">✓ Đã xác thực</span>
                @endif
            </div>
            <div>
                <div class="text-gray-400 text-xs mb-1">Số điện thoại</div>
                <div class="text-gray-800 font-medium">{{ $user->phone ?: 'Chưa cập nhật' }}</div>
                @if($user->phone_verified_at)
                <span class="text-xs text-green-600">✓ Đã xác thực</span>
                @endif
            </div>
            @if($user->sellerProfile)
            <div class="sm:col-span-2">
                <div class="text-gray-400 text-xs mb-1">Shop</div>
                <div class="text-gray-800 font-medium">{{ $user->sellerProfile->shop_name ?: 'Chưa đặt tên shop' }}</div>
            </div>
            @endif
            <div class="sm:col-span-2">
                <div class="text-gray-400 text-xs mb-1">Số dư ví</div>
                <div class="text-gray-800 font-medium text-red-600">
                    {{ number_format($user->wallet->balance ?? 0) }}đ
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 p-6">
        <div class="text-sm font-semibold text-gray-700 mb-4">Lối tắt</div>

        @if($user->sellerProfile && $user->sellerProfile->seller_status === 'active')
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <a href="{{ route('seller.dashboard') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
                <span class="text-xl">📊</span><span class="text-xs font-medium text-gray-700">Tổng quan</span>
            </a>
            <a href="{{ route('seller.products.index') }}" class="flex flex-col items-center gap-1.5 p-4 rounded-lg bg-gray-50 hover:bg-orange-50 text-center">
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

        @if(!$user->sellerProfile)
        <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="text-sm font-medium text-blue-700 mb-2">🏪 Bạn muốn bán hàng?</div>
            <a href="{{ route('seller.profile.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold px-4 py-2 rounded-lg inline-block">
                Đăng ký trở thành người bán
            </a>
        </div>
        @endif
    </div>
</div>
@endsection