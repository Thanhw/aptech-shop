@extends('layouts.app')
@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📦 Sản phẩm</h1>

    @if($products->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            <p class="text-5xl mb-4">📦</p>
            <p>Không có sản phẩm nào.</p>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product->id) }}"
                   class="group bg-white rounded-xl border 
                          {{ $product->is_currently_boosted ? 'border-orange-300 shadow-md' : 'border-gray-100' }} 
                          overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all">
                    <div class="relative aspect-square bg-gray-100">
                        @php
                            $firstImage = $product->images->first();
                            $imageUrl = $firstImage ? asset('storage/' . $firstImage->path) : null;
                        @endphp
                        
                        @if($imageUrl)
                            <img src="{{ $imageUrl }}" 
                                 alt="{{ $product->title }}"
                                 class="w-full h-full object-cover"
                                 loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-4xl">📦</div>
                        @endif
                        
                        {{-- Badge ưu tiên --}}
                        @if($product->is_currently_boosted)
                            @php
                                $promotion = $product->promotions()->where('status', 'active')->first();
                                $promotionType = $promotion->promotion_type ?? 'boost';
                            @endphp
                            
                            @if($promotionType === 'boost')
                                <span class="absolute top-2 left-2 bg-blue-500 text-white text-[11px] font-bold px-2 py-0.5 rounded shadow">
                                    🚀 ƯU TIÊN
                                </span>
                            @elseif($promotionType === 'featured')
                                <span class="absolute top-2 left-2 bg-yellow-500 text-white text-[11px] font-bold px-2 py-0.5 rounded shadow">
                                    ⭐ NỔI BẬT
                                </span>
                            @elseif($promotionType === 'highlight')
                                <span class="absolute top-2 left-2 bg-red-500 text-white text-[11px] font-bold px-2 py-0.5 rounded shadow">
                                    ✨ ĐẶC BIỆT
                                </span>
                            @endif
                        @endif
                        
                        {{-- Condition badge --}}
                        @if($product->condition_type === 'new')
                            <span class="absolute top-2 right-2 bg-green-600 text-white text-[11px] font-bold px-2 py-0.5 rounded">MỚI</span>
                        @elseif($product->condition_type === 'like_new')
                            <span class="absolute top-2 right-2 bg-blue-600 text-white text-[11px] font-bold px-2 py-0.5 rounded">NHƯ MỚI</span>
                        @elseif($product->condition_type === 'used_good')
                            <span class="absolute top-2 right-2 bg-yellow-600 text-white text-[11px] font-bold px-2 py-0.5 rounded">TỐT</span>
                        @elseif($product->condition_type === 'used_fair')
                            <span class="absolute top-2 right-2 bg-orange-600 text-white text-[11px] font-bold px-2 py-0.5 rounded">KHÁ</span>
                        @endif
                    </div>
                    
                    <div class="p-3">
                        <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600">
                            {{ $product->title }}
                        </div>
                        <div class="mt-1.5 text-red-600 font-bold">
                            {{ number_format($product->price, 0, ',', '.') }}đ
                            @if($product->original_price && $product->original_price > $product->price)
                                <span class="text-xs font-normal text-gray-400 line-through ml-1">
                                    {{ number_format($product->original_price, 0, ',', '.') }}đ
                                </span>
                            @endif
                        </div>
                        <div class="mt-1.5 flex items-center justify-between text-xs text-gray-400">
                            <span class="truncate">
                                {{ $product->location_province ?? $product->category->name ?? 'Chưa phân loại' }}
                            </span>
                            <span class="shrink-0 ml-2">
                                {{ $product->created_at ? $product->created_at->diffForHumans() : '' }}
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection