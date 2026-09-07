@extends('layouts.admin')
@section('title', 'Chi tiết sản phẩm')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">📦 {{ $product->title }}</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Ảnh sản phẩm --}}
        <div>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="aspect-square bg-gray-100">
                    @if($product->images->first())
                        <img src="{{ asset('storage/' . $product->images->first()->path) }}" 
                             alt="{{ $product->title }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-6xl">📦</div>
                    @endif
                </div>
                
                @if($product->images->count() > 1)
                    <div class="grid grid-cols-5 gap-2 p-3">
                        @foreach($product->images as $image)
                            <img src="{{ asset('storage/' . $image->path) }}" 
                                 alt="{{ $image->alt_text }}"
                                 class="w-full aspect-square object-cover rounded-lg border {{ $image->is_primary ? 'border-orange-500' : 'border-gray-200' }}">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Thông tin sản phẩm --}}
        <div>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-4">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-3xl font-bold text-red-600">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                    @if($product->original_price && $product->original_price > $product->price)
                        <span class="text-lg text-gray-400 line-through">{{ number_format($product->original_price, 0, ',', '.') }}đ</span>
                    @endif
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Danh mục</span>
                        <span class="font-medium">{{ $product->category->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Người bán</span>
                        <span class="font-medium">{{ $product->seller->username ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Cửa hàng</span>
                        <span class="font-medium">{{ $product->store->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tình trạng</span>
                        <span class="font-medium">{{ $product->condition_type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Số lượng</span>
                        <span class="font-medium">{{ $product->quantity }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Lượt xem</span>
                        <span class="font-medium">{{ $product->views }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Trạng thái</span>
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
                                'draft' => 'bg-gray-100 text-gray-600',
                                'pending' => 'bg-amber-100 text-amber-700',
                                'active' => 'bg-green-100 text-green-700',
                                'sold' => 'bg-blue-100 text-blue-700',
                                'expired' => 'bg-purple-100 text-purple-700',
                                'hidden' => 'bg-red-100 text-red-600',
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$product->status] ?? 'bg-gray-100' }}">
                            {{ $statusLabels[$product->status] ?? $product->status }}
                        </span>
                    </div>
                </div>

                {{-- Nút hành động --}}
                <div class="flex gap-3 mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.products.edit', $product) }}" 
                       class="flex-1 text-center bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors">
                        ✏️ Sửa
                    </a>
                    
                    @if($product->status === 'pending')
                        <form action="{{ route('admin.products.approve', $product) }}" method="POST" class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors">
                                ✅ Duyệt
                            </button>
                        </form>
                        <form action="{{ route('admin.products.reject', $product) }}" method="POST" class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors">
                                ❌ Từ chối
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Mô tả --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mt-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-3">📄 Mô tả</h2>
        <div class="text-gray-600 leading-relaxed whitespace-pre-line">
            {{ $product->description ?? 'Không có mô tả' }}
        </div>
    </div>

    {{-- Đánh giá --}}
    @if($product->reviews && $product->reviews->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mt-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">⭐ Đánh giá ({{ $product->reviews->count() }})</h2>
            <div class="space-y-4">
                @foreach($product->reviews as $review)
                    <div class="border-b border-gray-100 pb-4">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-medium">{{ $review->user->username ?? 'Người dùng' }}</span>
                            <span class="text-amber-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                        </div>
                        <p class="text-sm text-gray-600">{{ $review->comment }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection