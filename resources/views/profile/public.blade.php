@extends('layouts.app')
@section('title', $user->username . ' - Hồ sơ')

@section('content')
<div class="bg-gray-100 py-6">
    <div class="max-w-4xl mx-auto px-4">
        
        {{-- Profile Card --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-3xl overflow-hidden">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" 
                             alt="{{ $user->username }}"
                             class="w-full h-full object-cover">
                    @else
                        {{ mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1)) }}
                    @endif
                </div>
                
                <div class="flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-xl font-bold text-gray-800">{{ $user->display_name }}</h1>
                        
                        @if($user->hasActiveVip())
                            <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">⭐ VIP</span>
                        @endif
                        
                        @if($user->sellerProfile && $user->sellerProfile->seller_status === 'active')
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-0.5 rounded-full">🏪 Người bán</span>
                        @endif
                    </div>
                    
                    @if($user->sellerProfile && $user->sellerProfile->bio)
                        <p class="text-sm text-gray-500 mt-1">{{ $user->sellerProfile->bio }}</p>
                    @endif
                    
                    <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                        <span>📅 Tham gia {{ $user->created_at->format('m/Y') }}</span>
                        @if($user->sellerProfile)
                            <span>⭐ {{ number_format($user->sellerProfile->rating_avg ?? 0, 1) }} đánh giá</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Sản phẩm đang bán --}}
        @if($products->count() > 0)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">📦 Sản phẩm đang bán ({{ $products->count() }})</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($products as $product)
                        <a href="{{ route('products.show', $product->id) }}"
                           class="group border border-gray-100 rounded-lg overflow-hidden hover:shadow-lg transition-all">
                            <div class="aspect-square bg-gray-100">
                                @if($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->path) }}" 
                                         alt="{{ $product->title }}"
                                         class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="p-2">
                                <div class="text-xs text-gray-800 line-clamp-2 group-hover:text-orange-600">{{ $product->title }}</div>
                                <div class="text-xs font-bold text-red-600 mt-1">{{ number_format($product->price, 0, ',', '.') }}đ</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
        
        {{-- Đánh giá đã viết --}}
        @if($reviews->count() > 0)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">⭐ Đánh giá đã viết ({{ $reviews->count() }})</h2>
                <div class="space-y-4">
                    @foreach($reviews as $review)
                        <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                            <a href="{{ route('products.show', $review->product_id) }}" class="flex items-center gap-3 hover:bg-gray-50 p-2 rounded-lg transition-colors">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden shrink-0">
                                    @if($review->product && $review->product->images->first())
                                        <img src="{{ asset('storage/' . $review->product->images->first()->path) }}" 
                                             class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium text-gray-800 truncate">{{ $review->product->title ?? 'Sản phẩm' }}</div>
                                    <div class="text-yellow-500 text-xs">
                                        @for($i = 1; $i <= 5; $i++)
                                            {{ $i <= $review->rating ? '★' : '☆' }}
                                        @endfor
                                    </div>
                                </div>
                            </a>
                            @if($review->comment)
                                <p class="text-sm text-gray-600 mt-2 pl-14">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection