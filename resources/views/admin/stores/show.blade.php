@extends('layouts.admin')
@section('title', 'Chi tiết cửa hàng')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.stores.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">🏪 {{ $store->name }}</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Thông tin cửa hàng --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">
        <div class="h-32 bg-gradient-to-r from-orange-400 to-orange-600"></div>
        
        <div class="px-6 pb-6">
            <div class="flex items-start gap-4 -mt-10">
                <div class="w-20 h-20 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-3xl overflow-hidden shadow-lg">
                    @if($store->logo)
                        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" class="w-full h-full object-cover">
                    @else
                        🏪
                    @endif
                </div>
                <div class="flex-1 pt-12">
                    <h2 class="text-xl font-bold text-gray-800">{{ $store->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $store->description ?? 'Chưa có mô tả' }}</p>
                </div>
                <div class="pt-12">
                    @if($store->status === 'active')
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Hoạt động</span>
                    @elseif($store->status === 'suspended')
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">Tạm khóa</span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">{{ $store->status }}</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-4 gap-4 mt-6 pl-24">
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <div class="text-xl font-bold text-gray-800">👤 {{ $store->user->username ?? 'Chưa có' }}</div>
                    <div class="text-xs text-gray-500 mt-1">Chủ sở hữu</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <div class="text-xl font-bold text-gray-800">⭐ {{ number_format($store->rating_avg ?? 0, 1) }}</div>
                    <div class="text-xs text-gray-500 mt-1">Đánh giá ({{ $store->rating_count ?? 0 }})</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <div class="text-xl font-bold text-gray-800">📦 {{ $store->products_count ?? 0 }}</div>
                    <div class="text-xs text-gray-500 mt-1">Sản phẩm</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <div class="text-xl font-bold text-gray-800">💰 {{ $store->total_sales ?? 0 }}</div>
                    <div class="text-xs text-gray-500 mt-1">Đã bán</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sản phẩm của cửa hàng --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700">📦 Sản phẩm của cửa hàng</h3>
            <span class="text-xs text-gray-400">{{ $products->count() }} sản phẩm</span>
        </div>
        
        @if($products->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($products as $product)
                    <div class="flex items-center gap-3 px-6 py-3 hover:bg-gray-50 transition-colors">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}" 
                                     alt="{{ $product->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                📦
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('admin.products.show', $product) }}" class="text-sm font-medium text-gray-800 hover:text-orange-600 line-clamp-1">
                                {{ $product->title }}
                            </a>
                            <div class="text-xs text-gray-400">
                                @if($product->status === 'active')
                                    🟢 Đang bán
                                @elseif($product->status === 'pending')
                                    🟡 Chờ duyệt
                                @else
                                    {{ $product->status }}
                                @endif
                            </div>
                        </div>
                        <div class="text-sm font-bold text-gray-800 shrink-0">
                            {{ number_format($product->price, 0, ',', '.') }}đ
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-16 text-center text-gray-500">
                Cửa hàng chưa có sản phẩm.
            </div>
        @endif
    </div>
</div>
@endsection