@extends('layouts.app')
@section('title', $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🗂️ {{ $category->name }}</h1>
    
    @if($products->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            <p class="text-5xl mb-4">📦</p>
            <p>Không có sản phẩm nào trong danh mục này.</p>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product->id) }}"
                   class="group bg-white rounded-xl border 
                          {{ $product->is_currently_boosted ? 'border-orange-300 shadow-md' : 'border-gray-100' }} 
                          overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all">
                    <div class="relative aspect-square bg-gray-100">
                        @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->path) }}" 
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
                    </div>
                    
                    <div class="p-3">
                        <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600">
                            {{ $product->title }}
                        </div>
                        <div class="mt-1.5 text-red-600 font-bold">
                            {{ number_format($product->price, 0, ',', '.') }}đ
                        </div>
                        <div class="mt-1.5 flex items-center justify-between text-xs text-gray-400">
                            <span class="truncate">{{ $product->location_province ?? '' }}</span>
                            <span class="shrink-0 ml-2">{{ $product->created_at->diffForHumans() }}</span>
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