@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- Tiêu đề --}}
    <div class="flex items-center justify-between mb-6">

        <h1 class="text-2xl font-bold text-gray-800">
            {{ request()->routeIs('products.priority') ? 'Tin đăng ưu tiên' : 'Tin đăng mới nhất' }}
        </h1>

        <a href="{{ route('home') }}"
           class="text-orange-500 hover:text-orange-600 font-medium">
            ← Tất cả sản phẩm
        </a>

    </div>


    {{-- Danh sách sản phẩm --}}
    @if($products->count() > 0)

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">

            @foreach($products as $product)

                {{-- CARD SẢN PHẨM --}}
                <a href="{{ route('products.show', $product->id) }}"
                   class="bg-white rounded-xl shadow hover:shadow-lg overflow-hidden transition block">

                    {{-- Ảnh --}}
                    <div class="relative aspect-square bg-gray-100 overflow-hidden">

                        <x-product-thumb
                            :product="$product"
                            iconClass="w-12 h-12"
                        />

                    </div>


                    {{-- Thông tin --}}
                    <div class="p-3">

                        <h2 class="font-semibold text-gray-800 line-clamp-2">
                            {{ $product->title }}
                        </h2>

                        <p class="text-orange-500 font-bold mt-2">
                            {{ number_format($product->price) }} đ
                        </p>

                        @if($product->city)

                            <p class="text-sm text-gray-500 mt-1">
                                📍 {{ $product->city }}
                            </p>

                        @endif


                        @if($product->category)

                            <p class="text-xs text-gray-400 mt-1">
                                {{ $product->category->name }}
                            </p>

                        @endif

                    </div>

                </a>

            @endforeach

        </div>


        {{-- Phân trang --}}
        <div class="mt-8">

            {{ $products->links() }}

        </div>


    @else

        {{-- Không có sản phẩm --}}
        <div class="bg-white rounded-xl p-10 text-center">

            <p class="text-gray-500 text-lg">
                Chưa có sản phẩm nào.
            </p>

            <a href="{{ route('home') }}"
               class="inline-block mt-4 bg-orange-500 text-white px-5 py-2 rounded-lg">
                Xem tất cả sản phẩm
            </a>

        </div>

    @endif

</div>

@endsection