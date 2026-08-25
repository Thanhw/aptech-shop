@extends('layouts.app')
@section('title', 'Sản phẩm yêu thích')

@section('content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">❤️ Sản phẩm yêu thích</h1>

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
                                @if($product->images->first())
                                    <img src="{{ $product->images->first()->path }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br {{ $product->placeholder_gradient }} flex items-center justify-center text-4xl">
                                        {{ $product->category->icon ?? '📦' }}
                                    </div>
                                @endif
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