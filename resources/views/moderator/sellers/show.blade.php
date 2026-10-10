@extends('layouts.moderator')
@section('title', 'Chi tiết người bán')

@section('content')
@php
$statusConfig = [
'pending' => ['label' => 'Chờ duyệt', 'color' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500'],
'active' => ['label' => 'Đang hoạt động', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
'suspended' => ['label' => 'Tạm khóa', 'color' => 'bg-red-50 text-red-600 border-red-200', 'dot' => 'bg-red-500'],
'rejected' => ['label' => 'Đã từ chối', 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'],
];
$sc = $statusConfig[$seller->seller_status] ?? ['label' => $seller->seller_status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'];
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('moderator.sellers.index') }}"
                class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-xl font-bold text-gray-800 truncate">{{ $seller->shop_name }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    ID: <strong class="text-gray-700">#{{ $seller->id }}</strong>
                    • {{ $seller->user->username ?? '—' }}
                </p>
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border {{ $sc['color'] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
            {{ $sc['label'] }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: Profile + Info --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Profile Header --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                {{-- Cover --}}
                <div class="h-32 bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500"></div>

                {{-- Avatar + Name --}}
                <div class="px-5 pb-5 -mt-12 relative">
                    <div class="flex items-end justify-between gap-4">
                        <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-white shadow-lg bg-gray-100 shrink-0">
                            @if($seller->avatar)
                            <img src="{{ asset('storage/' . $seller->avatar) }}"
                                alt="{{ $seller->shop_name }}"
                                class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center bg-blue-500 text-white font-bold text-2xl">
                                {{ strtoupper(substr($seller->shop_name, 0, 1)) }}
                            </div>
                            @endif
                        </div>

                        {{-- Rating badge --}}
                        <div class="flex items-center gap-1.5 bg-amber-50 border border-amber-200 rounded-full px-3 py-1.5 shrink-0 mt-14">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                            </svg>
                            <span class="text-sm font-bold text-amber-700">
                                {{ number_format($seller->rating_avg ?? 0, 1) }}
                            </span>
                            <span class="text-xs text-amber-600">
                                ({{ number_format($seller->rating_count ?? 0) }} đánh giá)
                            </span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h2 class="text-lg font-bold text-gray-800">{{ $seller->shop_name }}</h2>
                        @if($seller->bio)
                        <p class="text-sm text-gray-600 mt-1 leading-relaxed">{{ $seller->bio }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <div class="text-xs text-gray-500 mb-1">Tổng doanh số</div>
                    <div class="text-lg font-bold text-gray-800">{{ number_format($seller->total_sales ?? 0) }}</div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <div class="text-xs text-gray-500 mb-1">Tỷ lệ phản hồi</div>
                    <div class="text-lg font-bold text-gray-800">
                        {{ number_format($seller->response_rate ?? 0, 1) }}%
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <div class="text-xs text-gray-500 mb-1">Thời gian giao</div>
                    <div class="text-lg font-bold text-gray-800">
                        {{ $seller->shipping_time_days ?? '—' }} ngày
                    </div>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Thông tin liên hệ</h3>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Username</span>
                        <span class="font-medium text-gray-800">{{ $seller->user->username ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Email</span>
                        <span class="font-medium text-gray-800">{{ $seller->user->email ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Số điện thoại</span>
                        <span class="font-medium text-gray-800">{{ $seller->user->phone ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ngày đăng ký</span>
                        <span class="font-medium text-gray-800">
                            {{ $seller->created_at ? $seller->created_at->format('d/m/Y H:i') : '—' }}
                        </span>
                    </div>
                    @if($seller->verified_at)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ngày xác minh</span>
                        <span class="font-medium text-emerald-600">
                            {{ $seller->verified_at->format('d/m/Y H:i') }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Recent Products --}}
            @if($seller->products && $seller->products->count() > 0)
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-gray-800">
                        Sản phẩm gần đây
                        <span class="text-xs font-normal text-gray-400 ml-1">({{ $seller->products->count() }})</span>
                    </h3>
                </div>

                <div class="space-y-2">
                    @foreach($seller->products->take(5) as $product)
                    <a href="{{ route('moderator.products.show', $product->id) }}"
                        class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 transition-colors group">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden border border-gray-200 shrink-0">
                            @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                alt="{{ $product->title }}"
                                class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate group-hover:text-blue-600 transition-colors">
                                {{ $product->title }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ number_format(round($product->price), 0, ',', '.') }}đ
                            </p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        {{-- RIGHT: Actions --}}
        <div class="space-y-4">

            {{-- Actions --}}
            @if($seller->seller_status === 'pending')
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Hành động kiểm duyệt</h3>

                <div class="space-y-2">
                    <form action="{{ route('moderator.sellers.approve', $seller->id) }}" method="POST"
                        onsubmit="return confirm('Duyệt người bán {{ $seller->shop_name }}?');">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Duyệt người bán
                        </button>
                    </form>

                    <form action="{{ route('moderator.sellers.reject', $seller->id) }}" method="POST"
                        onsubmit="return confirm('Từ chối người bán này?');">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Từ chối
                        </button>
                    </form>
                </div>
            </div>
            @endif

            {{-- Tạm khóa người bán --}}
            @if($seller->seller_status === 'active')
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Quản lý người bán</h3>
                <p class="text-xs text-gray-500 mb-3">
                    Tạm khóa sẽ ẩn toàn bộ sản phẩm đang bán của shop này.
                </p>

                <form action="{{ route('moderator.sellers.suspend', $seller->id) }}" method="POST"
                    onsubmit="return confirm('Tạm khóa người bán {{ $seller->shop_name }}? Toàn bộ sản phẩm đang bán sẽ bị ẩn.');">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Tạm khóa người bán
                    </button>
                </form>
            </div>
            @endif

            {{-- Mở khóa người bán --}}
            @if($seller->seller_status === 'suspended')
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Quản lý người bán</h3>
                <p class="text-xs text-gray-500 mb-3">
                    Người bán đang bị tạm khóa. Bạn có thể mở khóa để họ tiếp tục hoạt động.
                </p>

                <form action="{{ route('moderator.sellers.unsuspend', $seller->id) }}" method="POST"
                    onsubmit="return confirm('Mở khóa người bán {{ $seller->shop_name }}?');">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                        </svg>
                        Mở khóa người bán
                    </button>
                </form>
            </div>
            @endif

            {{-- Status Timeline --}}
            <div class="bg-gray-50 rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Trạng thái</h3>

                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="6" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-800">Đăng ký</p>
                            <p class="text-[11px] text-gray-500">
                                {{ $seller->created_at ? $seller->created_at->format('d/m/Y H:i') : '—' }}
                            </p>
                        </div>
                    </div>

                    @if($seller->verified_at)
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-800">Xác minh</p>
                            <p class="text-[11px] text-gray-500">
                                {{ $seller->verified_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Quick links --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Liên kết nhanh</h3>

                <div class="space-y-1">
                    <a href="{{ route('moderator.products.index', ['status' => 'all', 'search' => $seller->shop_name]) }}"
                        class="flex items-center gap-2 text-xs text-gray-600 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Sản phẩm của shop
                    </a>

                    <a href="{{ route('moderator.reviews.index', ['status' => 'all']) }}"
                        class="flex items-center gap-2 text-xs text-gray-600 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                        </svg>
                        Đánh giá của shop
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection