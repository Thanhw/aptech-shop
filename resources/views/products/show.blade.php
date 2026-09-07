@extends('layouts.app')
@section('title', $product->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="text-sm text-gray-500 mb-4 flex items-center gap-1.5 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-orange-600">Trang chủ</a>
        <span>/</span>
        @if($product->category)
            <a href="{{ route('home', ['category_id' => $product->category->id]) }}" class="hover:text-orange-600 inline-flex items-center gap-1">
                <x-icon :name="$product->category->icon_key" class="w-3.5 h-3.5" /> {{ $product->category->name }}
            </a>
            <span>/</span>
        @endif
        <span class="text-gray-700 line-clamp-1">{{ $product->title }}</span>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Ảnh sản phẩm --}}
        <div>
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                @php
                    $primaryImage = $product->images->first();
                    $imageUrl = $primaryImage ? asset('storage/' . $primaryImage->path) : null;
                @endphp
                
                @if($imageUrl)
                    <img src="{{ $imageUrl }}" 
                         alt="{{ $primaryImage->alt_text ?? $product->title }}"
                         class="w-full aspect-square object-cover"
                         id="main-image">
                @else
                    <div class="w-full aspect-square bg-gray-100 flex items-center justify-center text-6xl">
                        📦
                    </div>
                @endif
            </div>
            
            @if($product->images->count() > 1)
                <div class="grid grid-cols-5 gap-2 mt-2">
                    @foreach($product->images as $image)
                        <img src="{{ asset('storage/' . $image->path) }}" 
                             alt="{{ $image->alt_text }}"
                             class="w-full aspect-square object-cover rounded-lg border-2 cursor-pointer {{ $image->is_primary ? 'border-orange-500' : 'border-transparent' }}"
                             onclick="document.getElementById('main-image').src = this.src">
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Thông tin sản phẩm --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $product->title }}</h1>
            
            <div class="mt-3 flex items-center gap-2">
                <span class="text-3xl font-bold text-red-600">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                @if($product->original_price && $product->original_price > $product->price)
                    <span class="text-lg text-gray-400 line-through">{{ number_format($product->original_price, 0, ',', '.') }}đ</span>
                    <span class="text-sm text-green-600 font-medium">
                        -{{ round((1 - $product->price / $product->original_price) * 100) }}%
                    </span>
                @endif
            </div>

            <div class="mt-4 flex items-center gap-2">
                @if($product->condition_type === 'new')
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">Mới</span>
                @elseif($product->condition_type === 'like_new')
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">Như mới</span>
                @elseif($product->condition_type === 'used_good')
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-medium">Đã dùng - Tốt</span>
                @elseif($product->condition_type === 'used_fair')
                    <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-sm font-medium">Đã dùng - Khá</span>
                @endif
                
                @if($product->listing_type === 'negotiable')
                    <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium">Có thể thương lượng</span>
                @endif
            </div>

            <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">📍</span>
                    <span>{{ $product->location_ward }}, {{ $product->location_district }}, {{ $product->location_province }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">👁️</span>
                    <span>{{ $product->views }} lượt xem</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">📦</span>
                    <span>Còn {{ $product->quantity }} sản phẩm</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-gray-500">🕐</span>
                    <span>{{ $product->created_at->diffForHumans() }}</span>
                </div>
            </div>

            {{-- Nút hành động --}}
            <div class="mt-6 flex gap-3">
                @auth
                    @if(auth()->id() !== $product->seller_id)
                        {{-- Mua ngay --}}
                        <form action="{{ route('cart.store', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="buy_now" value="1">
                            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition-colors">
                                Mua ngay
                            </button>
                        </form>
                        
                        {{-- Thêm vào giỏ --}}
                        <form action="{{ route('cart.store', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-white border-2 border-orange-500 text-orange-500 font-bold py-3 rounded-xl hover:bg-orange-50 transition-colors">
                                Thêm vào giỏ
                            </button>
                        </form>
                        
                        {{-- Yêu thích --}}
                        <form action="{{ route('wishlist.store', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-12 h-12 bg-white border border-gray-200 rounded-xl flex items-center justify-center hover:bg-pink-50 hover:border-pink-300 transition-colors" title="Thêm vào yêu thích">
                                ❤️
                            </button>
                        </form>
                    @else
                        {{-- Sản phẩm của chính mình --}}
                        <div class="flex-1 text-center py-3 bg-gray-100 text-gray-500 rounded-xl">
                            Đây là sản phẩm của bạn
                        </div>
                        <a href="{{ route('seller.products.edit', $product->id) }}" 
                           class="flex-1 text-center bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 rounded-xl transition-colors">
                            Chỉnh sửa
                        </a>
                    @endif
                @else
                    {{-- Chưa đăng nhập --}}
                    <a href="{{ route('login') }}" class="flex-1 text-center bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition-colors">
                        Mua ngay
                    </a>
                    <a href="{{ route('login') }}" class="flex-1 text-center bg-white border-2 border-orange-500 text-orange-500 font-bold py-3 rounded-xl hover:bg-orange-50 transition-colors">
                        Thêm vào giỏ
                    </a>
                    <a href="{{ route('login') }}" class="w-12 h-12 bg-white border border-gray-200 rounded-xl flex items-center justify-center hover:bg-gray-50">
                        ❤️
                    </a>
                @endauth
            </div>

            {{-- Thông tin người bán --}}
            <div class="mt-6 bg-white rounded-xl border border-gray-100 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xl">
                        {{ strtoupper(substr($product->seller->username ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-medium">{{ $product->seller->username ?? 'Người bán' }}</div>
                        <div class="text-sm text-gray-500">{{ $product->store->name ?? 'Cá nhân' }}</div>
                    </div>
                    
                    @auth
                        @if(auth()->id() !== $product->seller_id)
                            <a href="{{ route('messages.start', $product->id) }}" 
                               class="ml-auto px-4 py-2 bg-blue-500 text-white rounded-lg text-sm font-medium hover:bg-blue-600 transition-colors">
                                💬 Chat ngay
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" 
                           class="ml-auto px-4 py-2 bg-blue-500 text-white rounded-lg text-sm font-medium hover:bg-blue-600 transition-colors">
                            💬 Đăng nhập để chat
                        </a>
                    @endauth
                </div>
            </div>
            
            {{-- Link đến cửa hàng --}}
            @if($product->store)
                <div class="mt-4">
                    <a href="{{ route('stores.show', $product->store->id) }}" 
                       class="flex items-center gap-2 text-blue-600 hover:text-blue-800">
                        🏪 Xem cửa hàng: {{ $product->store->name }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Mô tả sản phẩm --}}
    <div class="mt-8 bg-white rounded-xl border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Mô tả sản phẩm</h2>
        <div class="text-gray-600 leading-relaxed whitespace-pre-line">
            {{ $product->description ?? 'Không có mô tả' }}
        </div>
    </div>

    {{-- Sản phẩm liên quan --}}
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mt-8">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Sản phẩm liên quan</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('products.show', $related->id) }}"
                       class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all">
                        <div class="aspect-square bg-gray-100">
                            @if($related->images->first())
                                <img src="{{ asset('storage/' . $related->images->first()->path) }}" 
                                     alt="{{ $related->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-4xl">📦</div>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="text-sm text-gray-800 font-medium line-clamp-2">{{ $related->title }}</div>
                            <div class="mt-1 text-red-600 font-bold">{{ number_format($related->price, 0, ',', '.') }}đ</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection