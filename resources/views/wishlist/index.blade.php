@extends('layouts.app')
@section('title', 'Sản phẩm yêu thích')

@section('content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">❤️ Sản phẩm yêu thích</h1>

    @if($wishlists->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Bạn chưa yêu thích sản phẩm nào.
            <a href="{{ route('products.index') }}" class="text-orange-600 font-medium hover:underline">Khám phá ngay</a>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($wishlists as $wishlist)
                @php($product = $wishlist->product)
                @if($product)
                    <div class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all relative">
                        <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST" class="absolute top-2 right-2 z-10">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-8 h-8 rounded-full bg-white/90 shadow flex items-center justify-center hover:bg-red-50" title="Bỏ yêu thích">
                                <span class="text-red-500">❤️</span>
                            </button>
                        </form>
                        <a href="{{ route('products.show', $product->id) }}">
                            <div class="relative aspect-square bg-gray-100">
                                @if($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->path) }}" 
                                         alt="{{ $product->images->first()->alt_text ?? $product->title }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-4xl">
                                        📦
                                    </div>
                                @endif
                                
                                @if($product->is_boosted && $product->boosted_until > now())
                                    <span class="absolute top-2 left-2 bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">TIN ƯU TIÊN</span>
                                @endif
                            </div>
                            <div class="p-3">
                                <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600">
                                    {{ $product->title }}
                                </div>
                                <div class="mt-1.5 text-red-600 font-bold text-sm">
                                    {{ number_format($product->price) }}đ
                                    @if($product->original_price && $product->original_price > $product->price)
                                        <span class="text-xs text-gray-400 line-through ml-1">{{ number_format($product->original_price) }}đ</span>
                                    @endif
                                </div>
                                <div class="mt-1 flex items-center justify-between text-xs text-gray-400">
                                    <span>
                                        @if($product->location_district)
                                            {{ $product->location_district }}
                                        @elseif($product->location_province)
                                            {{ $product->location_province }}
                                        @endif
                                    </span>
                                    <span>{{ $product->created_at ? $product->created_at->diffForHumans() : '' }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="mt-6">{{ $wishlists->appends(request()->query())->links() }}</div>
    @endif
@endsection