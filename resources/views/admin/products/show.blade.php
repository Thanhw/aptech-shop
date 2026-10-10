@extends('layouts.admin')
@section('title', 'Chi tiết sản phẩm')

@section('content')
<div class="space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}"
                class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-xl font-bold text-gray-800 truncate">{{ $product->title }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">Mã sản phẩm: <strong class="text-gray-700">#{{ $product->id }}</strong></p>
            </div>
        </div>

        @php
        $statusLabels = [
        'draft' => 'Nháp',
        'pending' => 'Chờ duyệt',
        'active' => 'Đang bán',
        'sold' => 'Đã bán',
        'expired' => 'Hết hạn',
        'hidden' => 'Đã ẩn',
        ];
        $statusColors = [
        'draft' => 'bg-gray-50 text-gray-600 border-gray-200',
        'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
        'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'sold' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'expired' => 'bg-purple-50 text-purple-700 border-purple-200',
        'hidden' => 'bg-red-50 text-red-600 border-red-200',
        ];
        @endphp

        <span class="text-xs font-semibold px-3 py-1.5 rounded-full border {{ $statusColors[$product->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
            {{ $statusLabels[$product->status] ?? $product->status }}
        </span>
    </div>

    {{-- Success --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- ==================== 2 COLUMNS ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Images --}}
        <div>
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

                {{-- Main image --}}
                <div class="aspect-square bg-gray-100 relative group">
                    @if($product->images->first())
                    <img id="main-image"
                        src="{{ asset('storage/' . $product->images->first()->path) }}"
                        alt="{{ $product->title }}"
                        class="w-full h-full object-cover transition-opacity duration-200">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 8" />
                        </svg>
                    </div>
                    @endif

                    {{-- Image counter --}}
                    @if($product->images->count() > 0)
                    <span id="image-counter" class="absolute bottom-3 right-3 bg-black/60 text-white text-xs font-medium px-2.5 py-1 rounded-full">
                        1 / {{ $product->images->count() }}
                    </span>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @if($product->images->count() > 1)
                <div class="grid grid-cols-5 gap-2 p-3 border-t border-gray-100">
                    @foreach($product->images as $index => $image)
                    <button type="button"
                        onclick="changeImage('{{ asset('storage/' . $image->path) }}', {{ $index + 1 }})"
                        class="thumbnail-btn w-full aspect-square rounded-lg overflow-hidden border-2 transition-all
                                   {{ $image->is_primary ? 'border-orange-500' : 'border-gray-100 hover:border-orange-300' }}"
                        data-index="{{ $index + 1 }}">
                        <img src="{{ asset('storage/' . $image->path) }}"
                            alt="{{ $image->alt_text }}"
                            class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Script đổi ảnh --}}
        <script>
            function changeImage(src, index) {
                const mainImg = document.getElementById('main-image');
                const counter = document.getElementById('image-counter');

                // Fade effect
                mainImg.style.opacity = '0';

                setTimeout(() => {
                    mainImg.src = src;
                    mainImg.style.opacity = '1';
                }, 150);

                // Update counter
                if (counter) {
                    counter.textContent = index + ' / {{ $product->images->count() }}';
                }

                // Update active thumbnail
                document.querySelectorAll('.thumbnail-btn').forEach(btn => {
                    btn.classList.remove('border-orange-500');
                    btn.classList.add('border-gray-100');
                });

                const activeBtn = document.querySelector(`.thumbnail-btn[data-index="${index}"]`);
                if (activeBtn) {
                    activeBtn.classList.remove('border-gray-100', 'hover:border-orange-300');
                    activeBtn.classList.add('border-orange-500');
                }
            }
        </script>

        {{-- Info --}}
        <div class="space-y-4">

            {{-- Price + Info --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex items-baseline gap-3 mb-5">
                    <span class="text-3xl font-bold text-red-600">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                    @if($product->original_price && $product->original_price > $product->price)
                    <span class="text-lg text-gray-400 line-through">{{ number_format($product->original_price, 0, ',', '.') }}đ</span>
                    @endif
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Danh mục</span>
                        <span class="font-medium text-gray-800">{{ $product->category->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Người bán</span>
                        <span class="font-medium text-gray-800">{{ $product->seller->username ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Cửa hàng</span>
                        <span class="font-medium text-gray-800">{{ $product->store->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Tình trạng</span>
                        <span class="font-medium text-gray-800">
                            @if($product->condition_type === 'new') Mới
                            @elseif($product->condition_type === 'like_new') Như mới
                            @elseif($product->condition_type === 'used_good') Đã dùng - Tốt
                            @elseif($product->condition_type === 'used_fair') Đã dùng - Khá
                            @else {{ $product->condition_type }} @endif
                        </span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Số lượng</span>
                        <span class="font-medium text-gray-800">{{ $product->quantity }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Lượt xem</span>
                        <span class="font-medium text-gray-800">{{ number_format($product->views) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Ngày đăng</span>
                        <span class="font-medium text-gray-800">{{ $product->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-2">
                <a href="{{ route('admin.products.edit', $product) }}"
                    class="w-full inline-flex items-center justify-center gap-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Chỉnh sửa
                </a>

                @if($product->status === 'pending')
                <div class="grid grid-cols-2 gap-2">
                    <form action="{{ route('admin.products.approve', $product) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Duyệt
                        </button>
                    </form>
                    <form action="{{ route('admin.products.reject', $product) }}" method="POST"
                        onsubmit="return confirm('Từ chối sản phẩm này?');">
                        @csrf @method('PATCH')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Từ chối
                        </button>
                    </form>
                </div>
                @endif

                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                    onsubmit="return confirm('Xóa sản phẩm này? Hành động không thể hoàn tác.');">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 border border-red-300 text-red-600 hover:bg-red-50 text-sm font-semibold py-2.5 rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Xóa sản phẩm
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Description --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Mô tả sản phẩm</h2>
        </div>
        <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
            {{ $product->description ?? 'Không có mô tả' }}
        </div>
    </div>

    {{-- Reviews --}}
    @if($product->reviews && $product->reviews->count() > 0)
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
            </svg>
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">
                Đánh giá ({{ $product->reviews->count() }})
            </h2>
        </div>

        <div class="space-y-4">
            @foreach($product->reviews as $review)
            <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="font-medium text-sm text-gray-800">{{ $review->user->username ?? 'Người dùng' }}</span>
                    <span class="text-amber-500 text-xs">
                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                    </span>
                </div>
                <p class="text-sm text-gray-600">{{ $review->comment }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection