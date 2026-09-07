@extends('layouts.admin')
@section('title', 'Chi tiết người bán')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.sellers.index') }}" class="text-gray-400 hover:text-gray-600">
            ← Quay lại
        </a>
        <h1 class="text-2xl font-bold text-gray-800">👤 {{ $sellerProfile->user->username ?? 'Người bán' }}</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-2xl">
                {{ strtoupper(substr($sellerProfile->user->username ?? 'U', 0, 1)) }}
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $sellerProfile->shop_name ?? $sellerProfile->user->username }}</h2>
                <p class="text-sm text-gray-500">{{ $sellerProfile->bio ?? 'Chưa có giới thiệu' }}</p>
                <div class="flex items-center gap-3 mt-2 text-sm text-gray-600">
                    <span>⭐ {{ number_format($sellerProfile->rating_avg ?? 0, 1) }}</span>
                    <span>📦 {{ $sellerProfile->products_count ?? 0 }} sản phẩm</span>
                    <span>💰 {{ $sellerProfile->total_sales ?? 0 }} đã bán</span>
                </div>
            </div>
            <div class="ml-auto">
                @if($sellerProfile->seller_status === 'active')
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Hoạt động</span>
                @elseif($sellerProfile->seller_status === 'pending')
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Chờ duyệt</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">{{ $sellerProfile->seller_status }}</span>
                @endif
            </div>
        </div>

        {{-- Nút hành động --}}
        <div class="flex gap-3">
            @if($sellerProfile->seller_status === 'pending')
                <form action="{{ route('admin.sellers.approve', $sellerProfile) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg">✅ Duyệt</button>
                </form>
                <form action="{{ route('admin.sellers.reject', $sellerProfile) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg">❌ Từ chối</button>
                </form>
            @endif
            
            @if($sellerProfile->seller_status === 'active')
                <form action="{{ route('admin.sellers.suspend', $sellerProfile) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg">🔒 Khóa</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Sản phẩm của người bán --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700">📦 Sản phẩm ({{ $sellerProfile->products->count() }})</h3>
        </div>
        
        @if($sellerProfile->products->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($sellerProfile->products as $product)
                    <div class="flex items-center gap-3 px-6 py-3">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}" 
                                     alt="{{ $product->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                📦
                            @endif
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-medium">{{ $product->title }}</div>
                            <div class="text-xs text-gray-400">{{ $product->status }}</div>
                        </div>
                        <div class="text-sm font-bold">{{ number_format($product->price, 0, ',', '.') }}đ</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-16 text-center text-gray-500">Chưa có sản phẩm.</div>
        @endif
    </div>
</div>
@endsection