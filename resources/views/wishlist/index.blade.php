@extends('layouts.app')
@section('title', 'Sản phẩm yêu thích')

@section('content')
<h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        class="w-7 h-7 shrink-0"
        fill="#ef4444"
        stroke="#111827"
        stroke-width="1.6"
        stroke-linecap="round"
        stroke-linejoin="round"
    >
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/>
    </svg>

    Sản phẩm yêu thích
</h2>

    @if($items->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Bạn chưa yêu thích sản phẩm nào.
            <a href="{{ route('home') }}" class="text-orange-600 font-medium hover:underline">Khám phá ngay</a>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($items as $item)
                @php($product = $item->product)
                @if($product)
                    <div class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all relative">
                        <form action="{{ route('wishlist.destroy', $product->id) }}" method="POST" class="absolute top-2 right-2 z-10">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-8 h-8 rounded-full bg-white/90 shadow flex items-center justify-center hover:bg-red-50" title="Bỏ yêu thích">
                                ❤️
                            </button>
                        </form>
                        <a href="{{ route('products.show', $product->id) }}">
                            <div class="relative aspect-square bg-gray-100">
                                <x-product-thumb :product="$product" iconClass="w-12 h-12" />
                            </div>
                            <div class="p-3">
                                <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem]">{{ $product->title }}</div>
                                <div class="mt-1.5 text-red-600 font-bold text-sm">
                                    @if($product->listing_type === 'rent')
                                        {{ number_format($product->rent_price_per_day) }}đ/ngày
                                    @else
                                        {{ number_format($product->final_price ?? $product->price) }}đ
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="mt-6">{{ $items->links() }}</div>
    @endif
@endsection