@extends('layouts.moderator')
@section('title', 'Chi tiết sản phẩm')

@section('content')
@php
$statusConfig = [
'pending' => ['label' => 'Chờ duyệt', 'color' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500'],
'active' => ['label' => 'Đang bán', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
'hidden' => ['label' => 'Đã ẩn', 'color' => 'bg-red-50 text-red-600 border-red-200', 'dot' => 'bg-red-500'],
'draft' => ['label' => 'Nháp', 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'],
'sold' => ['label' => 'Đã bán', 'color' => 'bg-indigo-50 text-indigo-700 border-indigo-200', 'dot' => 'bg-indigo-500'],
];
$sc = $statusConfig[$product->status] ?? ['label' => $product->status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'];
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('moderator.products.index') }}"
                class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-xl font-bold text-gray-800 truncate">{{ $product->title }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Mã SP: <strong class="text-gray-700">#{{ $product->id }}</strong>
                </p>
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border {{ $sc['color'] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
            {{ $sc['label'] }}
        </span>
    </div>

    {{-- 2 Cột --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Left: Images + Info --}}
        <div class="space-y-4">
            {{-- Images --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="aspect-square bg-gray-100">
                    @if($product->images->first())
                    <img id="main-image"
                        src="{{ asset('storage/' . $product->images->first()->path) }}"
                        alt="{{ $product->title }}"
                        class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    @endif
                </div>

                @if($product->images->count() > 1)
                <div class="grid grid-cols-5 gap-2 p-3 border-t border-gray-100">
                    @foreach($product->images as $image)
                    <button type="button"
                        onclick="document.getElementById('main-image').src='{{ asset('storage/' . $image->path) }}'"
                        class="aspect-square rounded-lg overflow-hidden border-2 transition-all {{ $image->is_primary ? 'border-blue-500' : 'border-gray-100 hover:border-blue-300' }}">
                        <img src="{{ asset('storage/' . $image->path) }}"
                            alt="{{ $image->alt_text }}"
                            class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Description --}}
            @if($product->description)
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Mô tả</h3>
                <div class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                    {{ $product->description }}
                </div>
            </div>
            @endif
        </div>

        {{-- Right: Info + Actions --}}
        <div class="space-y-4">

            {{-- Price + Info --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-baseline gap-3 mb-4">
                    <span class="text-2xl font-bold text-red-600">{{ number_format(round($product->price), 0, ',', '.') }}đ</span>
                    @if($product->original_price && $product->original_price > $product->price)
                    <span class="text-sm text-gray-400 line-through">
                        {{ number_format(round($product->original_price), 0, ',', '.') }}đ
                    </span>
                    @endif
                </div>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Danh mục</span>
                        <span class="font-medium text-gray-800">{{ $product->category->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Người bán</span>
                        <span class="font-medium text-gray-800">{{ $product->seller->username ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Cửa hàng</span>
                        <span class="font-medium text-gray-800">{{ $product->store->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tình trạng</span>
                        <span class="font-medium text-gray-800">
                            @if($product->condition_type === 'new') Mới
                            @elseif($product->condition_type === 'like_new') Như mới
                            @elseif($product->condition_type === 'used_good') Đã dùng - Tốt
                            @elseif($product->condition_type === 'used_fair') Đã dùng - Khá
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Số lượng</span>
                        <span class="font-medium text-gray-800">{{ $product->quantity }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Lượt xem</span>
                        <span class="font-medium text-gray-800">{{ number_format($product->views) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ngày đăng</span>
                        <span class="font-medium text-gray-800">{{ $product->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if($product->location_province)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Khu vực</span>
                        <span class="font-medium text-gray-800">
                            {{ $product->location_ward }}, {{ $product->location_district }}, {{ $product->location_province }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Actions --}}
            @if(in_array($product->status, ['pending', 'active']))
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Hành động kiểm duyệt</h3>

                <div class="space-y-2">
                    @if($product->status === 'pending')
                    <form action="{{ route('moderator.products.approve', $product->id) }}" method="POST"
                        onsubmit="return confirm('Duyệt sản phẩm này?');">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Duyệt sản phẩm
                        </button>
                    </form>

                    <form action="{{ route('moderator.products.reject', $product->id) }}" method="POST"
                        onsubmit="return confirm('Từ chối sản phẩm này?');">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Từ chối (ẩn)
                        </button>
                    </form>
                    @endif

                    @if($product->status === 'active')
                    <form action="{{ route('moderator.products.hide', $product->id) }}" method="POST"
                        onsubmit="return confirm('Ẩn sản phẩm này?');">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                            Ẩn sản phẩm
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endif

            {{-- Mở lại sản phẩm (nếu đang hidden) --}}
            @if($product->status === 'hidden')
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Mở lại sản phẩm</h3>
                <p class="text-xs text-gray-500 mb-3">
                    Sản phẩm đang bị ẩn. Bạn có thể mở lại để hiển thị công khai.
                </p>

                <form action="{{ route('moderator.products.restore', $product->id) }}" method="POST"
                    onsubmit="return confirm('Mở lại sản phẩm này?');">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Mở lại sản phẩm
                    </button>
                </form>
            </div>
            @endif

            {{-- Thông tin kiểm duyệt (nếu đã xử lý) --}}
            @if($product->status === 'hidden' && $product->moderated_at)
            <div class="bg-gray-50 rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Thông tin kiểm duyệt</h3>
                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Người xử lý</span>
                        <span class="font-medium text-gray-800">{{ $product->moderator->username ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Thời gian</span>
                        <span class="font-medium text-gray-800">{{ $product->moderated_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if($product->moderation_note)
                    <div>
                        <span class="text-gray-500 block mb-1">Lý do</span>
                        <p class="text-gray-800 bg-white rounded-lg p-3 border border-gray-200">{{ $product->moderation_note }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection