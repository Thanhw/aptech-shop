@extends('layouts.app')
@section('title', 'Trang chủ - Sàn mua bán đồ cũ')

@section('hero')
    <div class="relative overflow-hidden bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500">
        <div class="pointer-events-none absolute -left-10 top-6 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none absolute right-10 -bottom-10 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none hidden lg:flex absolute left-6 top-1/2 -translate-y-1/2 text-6xl opacity-90 gap-6">
            <span class="drop-shadow-lg -rotate-6">📱</span>
            <span class="drop-shadow-lg rotate-6 mt-8">🛋️</span>
        </div>
        <div class="pointer-events-none hidden lg:flex absolute right-6 top-1/2 -translate-y-1/2 text-6xl opacity-90 gap-6">
            <span class="drop-shadow-lg rotate-6 mt-8">💻</span>
            <span class="drop-shadow-lg -rotate-6">👜</span>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 pt-14 pb-16 sm:pt-16 sm:pb-20">
            <h1 class="text-center text-3xl sm:text-4xl font-extrabold text-white mb-2 drop-shadow-sm">
                Giá tốt, gần bạn, chốt nhanh!
            </h1>
            <p class="text-center text-white/90 text-sm sm:text-base mb-8">
                Mua bán đồ cũ nhanh chóng, an toàn — hàng ngàn tin đăng mỗi ngày
            </p>

            <form method="GET" action="{{ route('home') }}"
                  class="max-w-4xl mx-auto bg-white rounded-full shadow-2xl flex items-center p-2">

                <div class="flex items-center flex-1 min-w-0 pl-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"/>
                    </svg>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm sản phẩm..."
                           class="w-full !border-0 !ring-0 !outline-none bg-transparent text-base py-3 px-2.5 truncate">
                </div>

                <div class="hidden sm:block w-px h-7 bg-gray-200 shrink-0"></div>

                <div class="hidden sm:flex items-center gap-1.5 pl-3 pr-2 shrink-0 max-w-[190px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-500 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 00.281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 103 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 002.273 1.765 11.842 11.842 0 00.976.544l.062.029.018.008.006.003zM10 11.25a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" clip-rule="evenodd"/>
                    </svg>
                    <select name="province" class="w-full !border-0 !ring-0 !outline-none bg-transparent text-sm font-medium text-gray-700 truncate cursor-pointer">
                        <option value="">Chọn khu vực</option>
                        @foreach($provinces as $p)
                            <option value="{{ $p }}" {{ request('province') == $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>

                @if(request('category_id'))
                    <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                @endif

                <button type="submit"
                        class="shrink-0 bg-orange-500 hover:bg-orange-600 text-white font-bold text-base px-7 sm:px-9 py-3 rounded-full transition-colors ml-1">
                    Tìm kiếm
                </button>
            </form>
        </div>
    </div>
@endsection

@section('content')
    <div class="flex gap-2 overflow-x-auto pb-4 pt-5 mb-4 -mx-1 px-1">
        <a href="{{ route('home', ['province' => request('province')]) }}"
           class="shrink-0 flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-medium border
                  {{ !request('category_id') ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-700 border-gray-200 hover:border-orange-400' }}">
            <span>🗂️</span> Tất cả
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('home', ['category_id' => $cat->id, 'keyword' => request('keyword'), 'province' => request('province')]) }}"
               class="shrink-0 flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-medium border
                      {{ request('category_id') == $cat->id ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-700 border-gray-200 hover:border-orange-400' }}">
                <x-icon :name="$cat->icon_key" class="w-4 h-4" /> {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <h2 class="text-lg font-bold text-gray-800 mb-4">
        @if(request('keyword')) 
            Kết quả cho "{{ request('keyword') }}"
        @else 
            Tin đăng mới nhất
        @endif
        @if(request('province')) 
            <span class="text-orange-600">tại {{ request('province') }}</span> 
        @endif
        <span class="text-gray-400 font-normal text-sm">({{ $products->total() }} sản phẩm)</span>
    </h2>

    @if($products->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Không tìm thấy sản phẩm nào phù hợp.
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
                                 alt="{{ $product->images->first()->alt_text ?? $product->title }}"
                                 class="w-full h-full object-cover"
                                 loading="lazy">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-4xl">
                                📦
                            </div>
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
                                @if($product->location_district)
                                    {{ $product->location_district }}
                                @elseif($product->location_province)
                                    {{ $product->location_province }}
                                @else
                                    {{ $product->category->name ?? 'Chưa phân loại' }}
                                @endif
                            </span>
                            <span class="shrink-0 ml-2">{{ $product->created_at ? $product->created_at->diffForHumans() : '' }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $products->appends(request()->query())->links() }}
        </div>
    @endif
@endsection
