@extends('layouts.app')
@section('title', 'Sản phẩm yêu thích')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center shrink-0 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-rose-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                @if($wishlists->total() > 0)
                    <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 bg-rose-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">
                        {{ $wishlists->total() > 99 ? '99+' : $wishlists->total() }}
                    </span>
                @endif
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Sản phẩm yêu thích</h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    @if($wishlists->total() > 0)
                        {{ $wishlists->total() }} sản phẩm đã lưu
                    @else
                        Chưa có sản phẩm nào
                    @endif
                </p>
            </div>
        </div>

        @if($wishlists->total() > 0)
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-orange-600 px-4 py-2.5 rounded-full border border-gray-200 hover:border-orange-300 hover:bg-orange-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Khám phá thêm
            </a>
        @endif
    </div>

    {{-- ==================== EMPTY STATE ==================== --}}
    @if($wishlists->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-20 text-center">
            <div class="w-24 h-24 mx-auto mb-5 rounded-full bg-rose-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-rose-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <p class="text-gray-700 font-semibold mb-1">Chưa có sản phẩm yêu thích</p>
            <p class="text-sm text-gray-400 mb-6">Lưu sản phẩm bạn thích để xem lại sau</p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-6 py-3 rounded-full transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Khám phá sản phẩm
            </a>
        </div>
    @else

        {{-- ==================== PRODUCT GRID ==================== --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($wishlists as $wishlist)
                @php
                    $product = $wishlist->product;
                    $isBoosted = $product && $product->is_boosted && $product->boosted_until && $product->boosted_until->isFuture();
                @endphp

                @if($product)
                    <div class="group bg-white rounded-xl border overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all relative
                                {{ $isBoosted ? 'border-orange-200' : 'border-gray-200' }}">

                        {{-- Nút bỏ yêu thích --}}
                        <form action="{{ route('wishlist.destroy', $wishlist->id) }}"
                              method="POST"
                              class="absolute top-2 right-2 z-20"
                              onsubmit="return confirm('Bỏ sản phẩm khỏi danh sách yêu thích?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-8 h-8 rounded-full bg-white/95 backdrop-blur shadow-md flex items-center justify-center hover:bg-rose-50 hover:scale-110 transition-all group/btn"
                                    title="Bỏ yêu thích">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500 group-hover/btn:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            </button>
                        </form>

                        <a href="{{ route('products.show', $product->id) }}" class="block">
                            {{-- Image --}}
                            <div class="relative aspect-square bg-gray-100 overflow-hidden">
                                @if($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                         alt="{{ $product->images->first()->alt_text ?? $product->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-gray-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                @endif

                                {{-- Badge ưu tiên --}}
                                @if($isBoosted)
                                    <span class="absolute top-2 left-2 bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow uppercase">
                                        Ưu tiên
                                    </span>
                                @endif

                                {{-- Badge tình trạng --}}
                                @if($product->condition_badge)
                                    <span class="absolute bottom-2 left-2 {{ $product->condition_badge['color'] }} text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">
                                        {{ $product->condition_badge['label'] }}
                                    </span>
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="p-3">
                                <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600 transition-colors">
                                    {{ $product->title }}
                                </div>

                                <div class="mt-1.5 flex items-baseline gap-1.5 flex-wrap">
                                    <span class="text-red-600 font-bold text-sm">
                                        {{ number_format($product->price, 0, ',', '.') }}đ
                                    </span>
                                    @if($product->original_price && $product->original_price > $product->price)
                                        <span class="text-xs text-gray-400 line-through">
                                            {{ number_format($product->original_price, 0, ',', '.') }}đ
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-1.5 flex items-center justify-between text-xs text-gray-400 gap-2">
                                    <span class="truncate">
                                        @if($product->location_district)
                                            {{ $product->location_district }}
                                        @elseif($product->location_province)
                                            {{ $product->location_province }}
                                        @else
                                            Chưa xác định
                                        @endif
                                    </span>
                                    <span class="shrink-0">
                                        {{ $product->created_at ? $product->created_at->diffForHumans(null, true) : '' }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($wishlists->hasPages())
            <div class="mt-6">
                {{ $wishlists->appends(request()->query())->links() }}
            </div>
        @endif

    @endif
</div>
@endsection