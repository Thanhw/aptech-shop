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
'admin' => 'bg-purple-50 text-purple-700 border-purple-200',
'moderator' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
'user' => 'bg-blue-50 text-blue-700 border-blue-200',
];
$roleLabel = $roleLabels[$user->role] ?? 'Người dùng';
$roleBadge = $roleBadges[$user->role] ?? 'bg-blue-50 text-blue-700 border-blue-200';

$hasActiveVip = $user->vipSubscriptions()
->where('status', 'active')
->where('end_date', '>', now())
->exists();

// Thống kê nhanh
$totalOrders = \App\Models\Order::where('buyer_id', $user->id)->count();
$totalWishlist = \App\Models\Wishlist::where('user_id', $user->id)->count();
$totalProducts = $user->sellerProfile
? \App\Models\Product::where('seller_id', $user->id)->where('status', 'active')->count()
: 0;

// Địa chỉ mặc định
$defaultAddress = $user->addresses->firstWhere('is_default', true) ?? $user->addresses->first();

// Format địa chỉ đầy đủ
$fullAddress = $defaultAddress
? implode(', ', array_filter([
$defaultAddress->address_detail,
$defaultAddress->ward,
$defaultAddress->district,
$defaultAddress->province,
]))
: null;
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- ==================== CARD 1: HEADER PROFILE ==================== --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Banner --}}
        <div class="h-32 sm:h-40 relative overflow-hidden
            {{ $user->cover_image ? '' : 'bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400' }}">

            @if($user->cover_image)
            {{-- Ảnh bìa user upload --}}
            <img src="{{ asset('storage/' . $user->cover_image) }}"
                alt="Cover"
                class="absolute inset-0 w-full h-full object-cover">
            {{-- Overlay tối nhẹ để nút nổi bật --}}
            <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/20"></div>
            @else
            {{-- Gradient mặc định + blur shapes --}}
            <div class="pointer-events-none absolute -left-4 top-2 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
            <div class="pointer-events-none absolute right-8 -bottom-4 w-32 h-32 rounded-full bg-white/10 blur-xl"></div>
            @endif

        </div>
        <div class="px-6 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-12">

                {{-- Avatar --}}
                <div class="shrink-0 relative">
                    <div class="w-24 h-24 rounded-full ring-4 ring-white bg-orange-100 shadow-lg overflow-hidden">
                        @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}"
                            alt="{{ $user->username }}"
                            class="w-full h-full object-cover">
                        @else
                        {{ mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1)) }}
                        @endif
                    </div>
                    @if($hasActiveVip)
                    <span class="absolute -bottom-1 -right-1 w-7 h-7 bg-amber-400 border-2 border-white rounded-full flex items-center justify-center shadow"
                        title="Thành viên VIP">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                        </svg>
                    </span>
                    @endif
                </div>

                {{-- Tên + badge --}}
                <div class="flex-1 min-w-0 mb-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-xl font-bold text-gray-900 truncate">{{ $user->username }}</h1>

                        {{-- Role badge --}}
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $roleBadge }}">
                            @if($user->role === 'admin')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            @elseif($user->role === 'moderator')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            @endif
                            {{ $roleLabel }}
                        </span>

                        {{-- VIP badge --}}
                        @if($hasActiveVip)
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2 py-0.5 rounded-md border bg-amber-50 text-amber-700 border-amber-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                            </svg>
                            VIP
                        </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-gray-500 mt-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Tham gia từ {{ $user->created_at->format('d/m/Y') }}
                    </div>
                </div>

                {{-- Nút chỉnh sửa --}}
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-full transition-colors shrink-0 w-fit shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Chỉnh sửa
                </a>
            </div>
        </div>
    </div>

    {{-- ==================== CARD 2: THỐNG KÊ NHANH ==================== --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        {{-- Đơn hàng --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 hover:border-orange-300 transition-colors">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-xs text-gray-500">Đơn mua</div>
                    <div class="text-lg font-bold text-gray-900">{{ $totalOrders }}</div>
                </div>
            </div>
        </div>

        {{-- Yêu thích --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 hover:border-orange-300 transition-colors">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-rose-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-xs text-gray-500">Yêu thích</div>
                    <div class="text-lg font-bold text-gray-900">{{ $totalWishlist }}</div>
                </div>
            </div>
        </div>

        {{-- Sản phẩm --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 hover:border-orange-300 transition-colors">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-xs text-gray-500">Đang bán</div>
                    <div class="text-lg font-bold text-gray-900">{{ $totalProducts }}</div>
                </div>
            </div>
        </div>

        {{-- Ví --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4 hover:border-orange-300 transition-colors">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-xs text-gray-500">Số dư ví</div>
                    <div class="text-sm font-bold text-red-600 truncate">
                        {{ number_format($user->wallet?->balance ?? 0, 0, ',', '.') }}đ
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== CARD 3: THÔNG TIN CÁ NHÂN ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Thông tin cá nhân</h2>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">

            {{-- Full name --}}
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.418.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                    </svg>
                    Họ và tên
                </div>
                <div class="text-sm font-medium text-gray-900">{{ $user->full_name ?: '—' }}</div>
            </div>

            {{-- Giới tính --}}
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Giới tính
                </div>
                <div class="text-sm font-medium text-gray-900">{{ $user->gender_label ?: '—' }}</div>
            </div>

            {{-- Ngày sinh --}}
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Ngày sinh
                </div>
                <div class="text-sm font-medium text-gray-900">
                    {{ $user->date_of_birth ? $user->date_of_birth->format('d/m/Y') : '—' }}
                </div>
            </div>

            {{-- Email --}}
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Email
                </div>
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-sm font-medium text-gray-900 truncate">{{ $user->email }}</span>
                    @if($user->email_verified_at)
                    <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Đã xác thực
                    </span>
                    @endif
                </div>
            </div>

            {{-- Phone --}}
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    Số điện thoại
                </div>
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-sm font-medium text-gray-900">{{ $user->phone ?: 'Chưa cập nhật' }}</span>
                    @if($user->phone_verified_at)
                    <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Đã xác thực
                    </span>
                    @endif
                </div>
            </div>

            {{-- Shop --}}
            @if($user->sellerProfile)
            <div>
                <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Shop
                </div>
                <div class="text-sm font-medium text-gray-900">
                    {{ $user->sellerProfile->shop_name ?: 'Chưa đặt tên shop' }}
                </div>
            </div>
            @endif

            {{-- Địa chỉ --}}
            <div class="sm:col-span-2">
                <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Địa chỉ
                </div>
                <div class="text-sm font-medium text-gray-900 truncate" title="{{ $fullAddress ?? '' }}">
                    {{ $fullAddress ?: 'Chưa cập nhật' }}
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== CARD 4: LỐI TẮT NHANH ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Lối tắt nhanh</h2>
        </div>

        <div class="p-6">

            {{-- === SELLER MENU === --}}
            @if($user->sellerProfile && $user->sellerProfile->seller_status === 'active')
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">

                <a href="{{ route('seller.dashboard') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-orange-50 border border-transparent hover:border-orange-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-gray-200 group-hover:border-orange-300 group-hover:bg-white flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500 group-hover:text-orange-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 group-hover:text-orange-700">Tổng quan</span>
                </a>

                <a href="{{ route('seller.products.index') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-orange-50 border border-transparent hover:border-orange-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-gray-200 group-hover:border-orange-300 group-hover:bg-white flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500 group-hover:text-orange-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 group-hover:text-orange-700">Sản phẩm</span>
                </a>

                <a href="{{ route('seller.wallet') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-orange-50 border border-transparent hover:border-orange-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-gray-200 group-hover:border-orange-300 group-hover:bg-white flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500 group-hover:text-orange-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 group-hover:text-orange-700">Ví thanh toán</span>
                </a>

                <a href="{{ route('seller.customers') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-orange-50 border border-transparent hover:border-orange-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-gray-200 group-hover:border-orange-300 group-hover:bg-white flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500 group-hover:text-orange-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 group-hover:text-orange-700">Khách hàng</span>
                </a>

                <a href="{{ route('vip.index') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gradient-to-br from-amber-50 to-orange-50 hover:from-amber-100 hover:to-orange-100 border border-amber-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-amber-200 flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-amber-700">Nâng cấp VIP</span>
                </a>
            </div>

            {{-- === ADMIN MENU === --}}
            @elseif($user->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
                class="group inline-flex items-center gap-3 p-4 rounded-xl bg-purple-50 hover:bg-purple-100 border border-purple-200 transition-all">
                <div class="w-11 h-11 rounded-lg bg-white border border-purple-200 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-semibold text-purple-800">Trang quản trị</div>
                    <div class="text-xs text-purple-600">Quản lý hệ thống</div>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-purple-400 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>

            {{-- === BUYER MENU === --}}
            @else
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">

                <a href="{{ route('buyer.dashboard') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-orange-50 border border-transparent hover:border-orange-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-gray-200 group-hover:border-orange-300 flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500 group-hover:text-orange-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 group-hover:text-orange-700">Chi tiêu</span>
                </a>

                <a href="{{ route('wishlist.index') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-orange-50 border border-transparent hover:border-orange-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-gray-200 group-hover:border-orange-300 flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500 group-hover:text-rose-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 group-hover:text-orange-700">Yêu thích</span>
                </a>

                <a href="{{ route('cart.index') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-orange-50 border border-transparent hover:border-orange-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-gray-200 group-hover:border-orange-300 flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500 group-hover:text-orange-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 group-hover:text-orange-700">Giỏ hàng</span>
                </a>

                <a href="{{ route('orders.index') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-orange-50 border border-transparent hover:border-orange-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-gray-200 group-hover:border-orange-300 flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500 group-hover:text-orange-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700 group-hover:text-orange-700">Đơn mua</span>
                </a>

                <a href="{{ route('vip.index') }}"
                    class="group flex flex-col items-center gap-2 p-4 rounded-xl bg-gradient-to-br from-amber-50 to-orange-50 hover:from-amber-100 hover:to-orange-100 border border-amber-200 transition-all">
                    <div class="w-11 h-11 rounded-lg bg-white border border-amber-200 flex items-center justify-center transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-amber-700">Nâng cấp VIP</span>
                </a>
            </div>
            @endif

            {{-- Chưa là seller → CTA đăng ký --}}
            @if(!$user->sellerProfile)
            <div class="mt-5 p-4 bg-blue-50 border border-blue-200 rounded-xl flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <div class="text-sm font-semibold text-blue-800">Bạn muốn bán hàng?</div>
                    <div class="text-xs text-blue-600 mt-0.5">Đăng ký trở thành người bán để đăng tin và tiếp cận hàng ngàn khách hàng.</div>
                </div>
                <a href="{{ route('seller.profile.create') }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-4 py-2 rounded-lg inline-block shrink-0 whitespace-nowrap">
                    Đăng ký ngay
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- ==================== CARD 5: CTA VIP (nếu chưa có) ==================== --}}
    @if(!$hasActiveVip)
    <a href="{{ route('vip.index') }}"
        class="block bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500 rounded-xl p-5 hover:shadow-lg transition-shadow relative overflow-hidden">
        <div class="pointer-events-none absolute -left-4 top-0 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
        <div class="relative flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-white/20 backdrop-blur flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-bold text-white">Nâng cấp VIP để nhận nhiều đặc quyền</div>
                <div class="text-xs text-white/90 mt-0.5">Ưu tiên hiển thị, giảm phí hoa hồng, hỗ trợ 24/7</div>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </div>
    </a>
    @endif

</div>
@endsection