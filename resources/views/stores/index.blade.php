@extends('layouts.app')
@section('title', 'Danh sách cửa hàng - AptechShop')

@section('content')
<div class="bg-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Trang chủ</a>
            <span>/</span>
            <span class="text-gray-800">Cửa hàng</span>
        </nav>

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Cửa hàng nổi bật</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Khám phá {{ $stores->total() }} cửa hàng uy tín trên AptechShop
                </p>
            </div>

            {{-- Sort --}}
            <select onchange="window.location.href=this.value" 
                    class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500 cursor-pointer bg-white">
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'rating']) }}" 
                        {{ request('sort') === 'rating' || !request('sort') ? 'selected' : '' }}>Đánh giá cao nhất</option>
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'sales']) }}" 
                        {{ request('sort') === 'sales' ? 'selected' : '' }}>Bán chạy nhất</option>
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'products']) }}" 
                        {{ request('sort') === 'products' ? 'selected' : '' }}>Nhiều sản phẩm nhất</option>
                <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" 
                        {{ request('sort') === 'newest' ? 'selected' : '' }}>Mới nhất</option>
            </select>
        </div>

        @if($stores->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 py-20 text-center">
                <div class="text-6xl mb-4 text-gray-300">🏪</div>
                <p class="text-lg font-medium text-gray-700 mb-2">Chưa có cửa hàng nào</p>
                <p class="text-sm text-gray-500 mb-6">Hãy quay lại sau để khám phá các cửa hàng uy tín</p>
                <a href="{{ route('home') }}" 
                   class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-lg transition-colors">
                    Về trang chủ
                </a>
            </div>
        @else
            {{-- Store Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($stores as $store)
                    <a href="{{ route('stores.show', $store) }}"
                       class="group bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        
                        {{-- Banner --}}
                        <div class="h-24 bg-gradient-to-r from-orange-400 to-amber-500 relative overflow-hidden">
                            @if($store->banner)
                                <img src="{{ asset('storage/' . $store->banner) }}" 
                                     alt="{{ $store->name }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @endif
                            
                            {{-- VIP Badge --}}
                            @if($store->user && $store->user->hasActiveVip())
                                <span class="absolute top-2 right-2 bg-white/90 backdrop-blur text-amber-700 text-[10px] font-bold px-2 py-1 rounded-full shadow-md">
                                    VIP
                                </span>
                            @endif
                        </div>

                        {{-- Logo --}}
                        <div class="px-5 -mt-8 relative">
                            <div class="w-16 h-16 rounded-xl bg-white border-4 border-white shadow-lg flex items-center justify-center text-2xl overflow-hidden">
                                @if($store->logo)
                                    <img src="{{ asset('storage/' . $store->logo) }}" 
                                         alt="{{ $store->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-orange-500 font-bold text-xl">
                                        {{ mb_strtoupper(mb_substr($store->name ?? 'S', 0, 1)) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="p-5 pt-3">
                            {{-- Store Name --}}
                            <div class="font-bold text-gray-800 group-hover:text-orange-600 transition-colors truncate">
                                {{ $store->name }}
                            </div>

                            {{-- Owner --}}
                            @if($store->user)
                                <div class="text-xs text-gray-500 mt-0.5 truncate">
                                    Người bán: {{ $store->user->display_name }}
                                </div>
                            @endif

                            {{-- Description --}}
                            @if($store->description)
                                <p class="text-sm text-gray-600 line-clamp-2 mt-2 mb-3 min-h-[2.5rem]">
                                    {{ $store->description }}
                                </p>
                            @else
                                <p class="text-sm text-gray-400 italic mt-2 mb-3 min-h-[2.5rem]">
                                    Chưa có mô tả
                                </p>
                            @endif

                            {{-- Rating Stars --}}
                            <div class="flex items-center gap-1 mb-3">
                                <div class="flex">
                                    @php
                                        $rating = round($store->rating_avg ?? 0);
                                    @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="text-sm {{ $i <= $rating ? 'text-yellow-500' : 'text-gray-300' }}">★</span>
                                    @endfor
                                </div>
                                <span class="text-xs text-gray-600 ml-1">
                                    {{ number_format($store->rating_avg ?? 0, 1) }}
                                    ({{ $store->rating_count ?? 0 }})
                                </span>
                            </div>

                            {{-- Stats --}}
                            <div class="grid grid-cols-3 gap-2 pt-3 border-t border-gray-100">
                                <div class="text-center">
                                    <div class="text-sm font-bold text-gray-800">
                                        {{ $store->products_count ?? 0 }}
                                    </div>
                                    <div class="text-[10px] text-gray-500 uppercase tracking-wide">Sản phẩm</div>
                                </div>
                                <div class="text-center border-l border-r border-gray-100">
                                    <div class="text-sm font-bold text-gray-800">
                                        {{ $store->total_sales ?? 0 }}
                                    </div>
                                    <div class="text-[10px] text-gray-500 uppercase tracking-wide">Đã bán</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-sm font-bold text-gray-800">
                                        {{ $store->followers_count ?? 0 }}
                                    </div>
                                    <div class="text-[10px] text-gray-500 uppercase tracking-wide">Theo dõi</div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $stores->appends(request()->query())->links() }}
            </div>
        @endif

        {{-- Section: Top Stores --}}
        @if(!$stores->isEmpty() && $stores->currentPage() === 1)
            <div class="mt-10 bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">Bảng xếp hạng cửa hàng</h2>
                
                <div class="space-y-3">
                    @foreach($stores->take(3) as $index => $store)
                        @php
                            $rankColors = ['text-yellow-500', 'text-gray-400', 'text-amber-600'];
                            $rankLabels = ['Hạng 1', 'Hạng 2', 'Hạng 3'];
                        @endphp
                        <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                            {{-- Rank --}}
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center shrink-0 border border-gray-200">
                                <span class="font-bold text-lg {{ $rankColors[$index] ?? 'text-gray-500' }}">
                                    #{{ $index + 1 }}
                                </span>
                            </div>

                            {{-- Logo --}}
                            <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center shrink-0">
                                @if($store->logo)
                                    <img src="{{ asset('storage/' . $store->logo) }}" 
                                         alt="{{ $store->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-orange-500 font-bold">
                                        {{ mb_strtoupper(mb_substr($store->name ?? 'S', 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('stores.show', $store) }}" 
                                   class="font-semibold text-gray-800 hover:text-orange-600 truncate block">
                                    {{ $store->name }}
                                </a>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    {{ $store->products_count ?? 0 }} sản phẩm · {{ $store->total_sales ?? 0 }} đã bán
                                </div>
                            </div>

                            {{-- Rating --}}
                            <div class="text-right shrink-0">
                                <div class="font-bold text-gray-800">
                                    {{ number_format($store->rating_avg ?? 0, 1) }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $rankLabels[$index] ?? '' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection