@extends('layouts.app')
@section('title', 'AptechShop - Mua bán đồ cũ uy tín')

@section('hero')
{{-- ==================== HERO BANNER ==================== --}}
<div class="relative bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500 pt-24 pb-12" style="z-index: 10;">
    <div class="pointer-events-none absolute -left-10 top-6 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>
    <div class="pointer-events-none absolute right-10 -bottom-10 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>

    <div class="relative max-w-5xl mx-auto px-4">
        <h1 class="text-center text-2xl sm:text-3xl font-extrabold text-white mb-2 drop-shadow-sm">
            Giá tốt, gần bạn, chốt nhanh!
        </h1>
        <p class="text-center text-white/90 text-sm mb-6">
            Mua bán đồ cũ nhanh chóng, an toàn — hàng ngàn tin đăng mỗi ngày
        </p>

        {{-- Search Form --}}
        <div class="max-w-3xl mx-auto relative" id="hero-search-wrapper" style="z-index: 100;">
            <form method="GET" action="{{ route('home') }}"
                class="bg-white rounded-full shadow-2xl flex items-center p-1.5"
                id="hero-search-form">

                <div class="pl-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                    </svg>
                </div>

                <input type="text"
                    name="keyword"
                    id="hero-search-input"
                    value="{{ request('keyword') }}"
                    placeholder="Tìm sản phẩm..."
                    autocomplete="off"
                    class="flex-1 border-0 ring-0 outline-none bg-transparent text-sm py-2.5 px-3 truncate">

                <button type="button"
                    id="hero-search-clear"
                    class="hidden px-2 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="hidden sm:block w-px h-6 bg-gray-200 shrink-0"></div>

                <div class="hidden sm:flex items-center gap-2 pl-3 pr-2 shrink-0 max-w-[200px]">
                    <div class="hidden sm:block relative shrink-0" id="province-dropdown-wrapper">
                        <input type="hidden" name="province" id="province-input" value="{{ request('province') }}">

                        <button type="button"
                            id="province-toggle"
                            class="flex items-center gap-2 px-3 py-2 hover:bg-gray-50 rounded-full transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span id="province-label" class="text-sm font-medium text-gray-700 max-w-[120px] truncate">
                                {{ request('province') ?: 'Toàn quốc' }}
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="province-dropdown"
                            class="hidden absolute top-full right-0 mt-2 w-72 bg-white rounded-xl shadow-2xl border border-gray-100"
                            style="z-index: 9999;">

                            <div class="px-3 py-2 border-b border-gray-100 flex items-center justify-between">
                                <span class="text-xs font-semibold text-gray-500 uppercase">Chọn khu vực</span>
                                <button type="button" onclick="document.getElementById('province-dropdown').classList.add('hidden')"
                                    class="text-gray-400 hover:text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="px-3 py-2 border-b border-gray-100">
                                <div class="relative">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input type="text"
                                        id="province-search"
                                        placeholder="Tìm tỉnh/thành..."
                                        class="w-full pl-9 pr-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-orange-500">
                                </div>
                            </div>

                            <div class="overflow-y-auto" style="max-height: 300px;">
                                <div class="p-1">
                                    <button type="button"
                                        onclick="selectProvince('', 'Toàn quốc')"
                                        class="w-full flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-orange-50 rounded-lg transition-colors province-option">
                                        <span class="text-base">🌏</span>
                                        <span class="font-medium">Toàn quốc</span>
                                    </button>

                                    <div class="my-1 border-t border-gray-100"></div>

                                    @foreach($provinces as $p)
                                    <button type="button"
                                        onclick="selectProvince('{{ $p }}', '{{ $p }}')"
                                        class="w-full flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-orange-50 rounded-lg transition-colors province-option
                               {{ request('province') == $p ? 'bg-orange-50 text-orange-600' : '' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.65713.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>{{ $p }}</span>
                                        @if(request('province') == $p)
                                        <span class="ml-auto text-orange-600">✓</span>
                                        @endif
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if(request('category_id'))
                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                @endif

                <button type="submit"
                    class="shrink-0 bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm px-6 py-2.5 rounded-full transition-colors">
                    Tìm kiếm
                </button>
            </form>

            <div id="hero-search-suggestions"
                class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden"
                style="z-index: 9999; position: absolute;">
                <div id="hero-search-suggestions-content" class="max-h-96 overflow-y-auto"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
{{-- ==================== NỀN XÁM BAO QUANH ==================== --}}
<div class="bg-gray-100 py-6" id="products-section">
    <div class="max-w-7xl mx-auto px-4">

        {{-- ==================== CATEGORY NAVIGATION ==================== --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm mb-6" style="position: relative; z-index: 1;">
            <div class="px-4 sm:px-6 py-4">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-semibold text-gray-700">
                        Danh mục nổi bật
                        @if(request('category_id'))
                        @php
                        $activeCategory = $categories->firstWhere('id', request('category_id'));
                        @endphp
                        @if($activeCategory)
                        <span class="text-orange-600 font-normal">— Đang xem: {{ $activeCategory->name }}</span>
                        @endif
                        @endif
                    </h2>
                    <a href="{{ route('categories.index') }}" class="text-xs text-orange-600 hover:text-orange-700 font-medium">
                        Xem tất cả →
                    </a>
                </div>

                <div class="relative">
                    <div id="category-scroll" class="flex gap-4 overflow-x-auto scrollbar-hide pb-2 cursor-grab active:cursor-grabbing select-none">
                        <a href="{{ route('home', array_filter(['province' => request('province'), 'keyword' => request('keyword'), 'sort' => request('sort')])) }}"
                            class="shrink-0 flex flex-col items-center gap-2 w-20 group">
                            <div class="w-16 h-16 rounded-xl flex items-center justify-center overflow-hidden transition-all
                                {{ !request('category_id') 
                                    ? 'bg-orange-500 border-2 border-orange-500 shadow-md' 
                                    : 'bg-gray-50 border border-gray-100 group-hover:border-orange-300 group-hover:bg-orange-50' }}">
                                <span class="text-2xl">{{ !request('category_id') ? '✓' : '🏠' }}</span>
                            </div>
                            <span class="text-xs text-center leading-tight line-clamp-2 transition-colors
                                 {{ !request('category_id') 
                                     ? 'text-orange-600 font-semibold' 
                                     : 'text-gray-700 group-hover:text-orange-600' }}">
                                Tất cả
                            </span>
                        </a>

                        @foreach($categories as $cat)
                        @php
                        $isActive = request('category_id') == $cat->id;
                        @endphp
                        <a href="{{ route('home', array_filter(['category_id' => $cat->id, 'province' => request('province'), 'keyword' => request('keyword'), 'sort' => request('sort')])) }}"
                            class="shrink-0 flex flex-col items-center gap-2 w-20 group">
                            <div class="relative w-16 h-16 rounded-xl flex items-center justify-center overflow-hidden transition-all
                                    {{ $isActive 
                                        ? 'bg-orange-500 border-2 border-orange-500 shadow-md' 
                                        : 'bg-gray-50 border border-gray-100 group-hover:border-orange-300 group-hover:bg-orange-50' }}">
                                @if($cat->icon)
                                <img src="{{ asset('storage/' . $cat->icon) }}"
                                    alt="{{ $cat->name }}"
                                    class="w-full h-full object-cover
                {{ $isActive ? 'brightness-0 invert' : '' }}">
                                @elseif($cat->image)
                                <img src="{{ asset('storage/' . $cat->image) }}"
                                    alt="{{ $cat->name }}"
                                    class="w-full h-full object-cover
                {{ $isActive ? 'opacity-80' : '' }}">
                                @else
                                <span class="text-2xl {{ $isActive ? 'text-white' : '' }}">📦</span>
                                @endif

                                @if($isActive)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-white text-orange-600 rounded-full flex items-center justify-center text-xs font-bold shadow-md border border-orange-200">
                                    ✓
                                </span>
                                @endif
                            </div>

                            <span class="text-xs text-center leading-tight line-clamp-2 transition-colors
                                     {{ $isActive 
                                         ? 'text-orange-600 font-semibold' 
                                         : 'text-gray-700 group-hover:text-orange-600' }}">
                                {{ $cat->name }}
                            </span>
                        </a>
                        @endforeach
                    </div>
                </div>

                @if(request('category_id') || request('province') || request('keyword'))
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-2 flex-wrap">
                    <span class="text-xs text-gray-500">Đang lọc:</span>

                    @if(request('category_id'))
                    @php
                    $activeCategory = $categories->firstWhere('id', request('category_id'));
                    @endphp
                    @if($activeCategory)
                    <span class="inline-flex items-center gap-1 bg-orange-50 text-orange-700 text-xs font-medium px-2.5 py-1 rounded-full border border-orange-200">
                        📁 {{ $activeCategory->name }}
                        <a href="{{ route('home', array_filter(['keyword' => request('keyword'), 'province' => request('province'), 'sort' => request('sort')])) }}"
                            class="hover:text-orange-900 ml-0.5">✕</a>
                    </span>
                    @endif
                    @endif

                    @if(request('province'))
                    <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full border border-blue-200">
                        📍 {{ request('province') }}
                        <a href="{{ route('home', array_filter(['category_id' => request('category_id'), 'keyword' => request('keyword'), 'sort' => request('sort')])) }}"
                            class="hover:text-blue-900 ml-0.5">✕</a>
                    </span>
                    @endif

                    @if(request('keyword'))
                    <span class="inline-flex items-center gap-1 bg-purple-50 text-purple-700 text-xs font-medium px-2.5 py-1 rounded-full border border-purple-200">
                        🔍 "{{ request('keyword') }}"
                        <a href="{{ route('home', array_filter(['category_id' => request('category_id'), 'province' => request('province'), 'sort' => request('sort')])) }}"
                            class="hover:text-purple-900 ml-0.5">✕</a>
                    </span>
                    @endif

                    <a href="{{ route('home') }}" class="text-xs text-gray-500 hover:text-red-600 font-medium ml-auto">
                        ✕ Xóa tất cả bộ lọc
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- ==================== KHUNG 1: TIN ƯU TIÊN (CUỘN NGANG) ==================== --}}
        @if($boostedProducts->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">
            <div class="p-4 sm:p-6">

                {{-- Header --}}
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <span class="inline-block w-1 h-5 bg-orange-500 rounded"></span>
                            Tin ưu tiên
                        </h2>
                        <p class="text-xs text-gray-400 mt-0.5 ml-3">Sản phẩm được đẩy lên đầu</p>
                    </div>

                    <div class="flex items-center gap-2">
                        {{-- Nút cuộn trái --}}
                        <button type="button" id="boosted-scroll-prev" class="boosted-nav-btn" aria-label="Cuộn trái">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        {{-- Nút cuộn phải --}}
                        <button type="button" id="boosted-scroll-next" class="boosted-nav-btn" aria-label="Cuộn phải">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        {{-- Nút Xem thêm --}}
                        <a href="{{ route('products.index', ['boosted' => 1] + request()->only(['keyword', 'province', 'category_id'])) }}"
                            class="boosted-see-more">
                            Xem thêm
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Scroll track --}}
                <div class="relative">
                    <div id="boosted-fade-left" class="boosted-fade boosted-fade-left hidden"></div>
                    <div id="boosted-fade-right" class="boosted-fade boosted-fade-right"></div>

                    <div id="boosted-scroll" class="flex gap-4 overflow-x-auto pb-2">
                        @foreach($boostedProducts as $product)
                        <a href="{{ route('products.show', $product->id) }}"
                            class="boosted-card group bg-white rounded-lg border border-orange-200 overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all">

                            <div class="relative w-full aspect-square bg-gray-100">
                                @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                    alt="{{ $product->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    loading="lazy">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs">
                                    Không có ảnh
                                </div>
                                @endif

                                @if($product->condition_badge)
                                <span class="absolute top-2 left-2 {{ $product->condition_badge['color'] }} text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">
                                    {{ $product->condition_badge['label'] }}
                                </span>
                                @endif

                                @if($product->priority_badge)
                                <span class="absolute top-2 right-2 {{ $product->priority_badge['color'] }} text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">
                                    {{ $product->priority_badge['label'] }}
                                </span>
                                @endif
                            </div>

                            <div class="p-3">
                                <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600 transition-colors">
                                    {{ $product->title }}
                                </div>
                                <div class="mt-1.5 text-red-600 font-bold text-sm">
                                    {{ number_format($product->price, 0, ',', '.') }}đ
                                    @if($product->original_price && $product->original_price > $product->price)
                                    <span class="text-xs font-normal text-gray-400 line-through ml-1">
                                        {{ number_format($product->original_price, 0, ',', '.') }}đ
                                    </span>
                                    @endif
                                </div>
                                @php
                                $fullLocation = implode(', ', array_filter([
                                $product->location_ward,
                                $product->location_district,
                                $product->location_province,
                                ])) ?: 'Chưa xác định';
                                @endphp

                                <div class="mt-1 text-xs text-gray-400 truncate"
                                    title="{{ $fullLocation }}">
                                    {{ $fullLocation }}
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ==================== KHUNG 2: TẤT CẢ SẢN PHẨM ==================== --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">
            <div class="p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">
                            @php
                            $sortTitles = [
                            'newest' => 'Tin đăng mới nhất',
                            'price_asc' => 'Giá thấp đến cao',
                            'price_desc' => 'Giá cao đến thấp',
                            'views' => 'Xem nhiều nhất',
                            ];
                            $currentSort = request('sort', 'newest');
                            $sortTitle = $sortTitles[$currentSort] ?? 'Tin đăng mới nhất';
                            @endphp

                            @if(request('keyword'))
                            Kết quả cho "{{ request('keyword') }}"
                            @elseif(request('category_id'))
                            Sản phẩm theo danh mục
                            @else
                            {{ $sortTitle }}
                            @endif
                            @if(request('province'))
                            <span class="text-orange-600">tại {{ request('province') }}</span>
                            @endif
                        </h2>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $products->total() }} sản phẩm</p>
                    </div>

                    <select id="sort-select" onchange="sortProducts(this.value)"
                        class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:border-orange-500 cursor-pointer">
                        <option value="newest" {{ request('sort') === 'newest' || !request('sort') ? 'selected' : '' }}>Mới nhất</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Giá thấp đến cao</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Giá cao đến thấp</option>
                        <option value="views" {{ request('sort') === 'views' ? 'selected' : '' }}>Xem nhiều nhất</option>
                    </select>
                </div>

                @if($products->isEmpty())
                <div class="bg-gray-50 rounded-lg border border-gray-100 py-16 text-center text-gray-500">
                    <p class="mb-2">Không tìm thấy sản phẩm nào phù hợp.</p>
                    <a href="{{ route('home') }}" class="text-orange-600 hover:text-orange-700 font-medium text-sm">
                        Xem tất cả sản phẩm
                    </a>
                </div>
                @else
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                    @foreach($products as $product)
                    <a href="{{ route('products.show', $product->id) }}"
                        class="group bg-white rounded-lg border 
                          {{ $product->is_currently_boosted ? 'border-orange-200' : 'border-gray-100' }} 
                          overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all">
                        <div class="relative w-full aspect-square bg-gray-100">
                            @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                alt="{{ $product->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                loading="lazy">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                Không có ảnh
                            </div>
                            @endif

                            @if($product->condition_badge)
                            <span class="absolute top-2 left-2 {{ $product->condition_badge['color'] }} text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">
                                {{ $product->condition_badge['label'] }}
                            </span>
                            @endif

                            @if($product->priority_badge)
                            <span class="absolute top-2 right-2 {{ $product->priority_badge['color'] }} text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">
                                {{ $product->priority_badge['label'] }}
                            </span>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600 transition-colors">
                                {{ $product->title }}
                            </div>
                            <div class="mt-1.5 text-red-600 font-bold text-sm">
                                {{ number_format($product->price, 0, ',', '.') }}đ
                                @if($product->original_price && $product->original_price > $product->price)
                                <span class="text-xs font-normal text-gray-400 line-through ml-1">
                                    {{ number_format($product->original_price, 0, ',', '.') }}đ
                                </span>
                                @endif
                            </div>
                            @php
                            $fullLocation = implode(', ', array_filter([
                            $product->location_ward,
                            $product->location_district,
                            $product->location_province,
                            ])) ?: 'Chưa xác định';
                            @endphp

                            <div class="mt-1 text-xs text-gray-400 truncate"
                                title="{{ $fullLocation }}">
                                {{ $fullLocation }}
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $products->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>

        {{-- ==================== SECTION: GIỚI THIỆU ==================== --}}
        <section class="mb-6">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-4">
                    AptechShop - Chợ Mua Bán, Rao Vặt Trực Tuyến Hàng Đầu Của Người Việt
                </h2>

                <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p>
                        AptechShop chính thức gia nhập thị trường Việt Nam vào đầu năm 2024, với mục đích tạo ra cho bạn một kênh rao vặt trung gian,
                        kết nối người mua với người bán lại với nhau bằng những giao dịch cực kỳ đơn giản, tiện lợi, nhanh chóng, an toàn,
                        mang đến hiệu quả bất ngờ.
                    </p>

                    <p>
                        Đến nay, AptechShop tự hào là Website rao vặt được ưa chuộng hàng đầu Việt Nam. Hàng ngàn món hời từ
                        <span class="font-medium text-gray-700">Bất động sản, Nhà cửa, Xe cộ, Đồ điện tử, Thú cưng, Vật dụng cá nhân...</span>
                        đến <span class="font-medium text-gray-700">tìm việc làm, thông tin tuyển dụng</span>, các dịch vụ - du lịch được đăng tin,
                        rao bán trên AptechShop.
                    </p>

                    <p>
                        Với AptechShop, bạn có thể để đăng mua bán, trao đổi bất cứ một loại mặt hàng nào, dù đó là đồ cũ hay đồ mới với nhiều lĩnh vực:
                    </p>
                </div>

                <div id="intro-more" class="hidden mt-3 space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p>
                        <span class="font-semibold text-gray-800">Bất động sản:</span>
                        Cho thuê, Mua bán nhà đất, căn hộ chung cư, văn phòng mặt bằng kinh doanh, phòng trọ đa dạng về diện tích, vị trí
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800">Phương tiện đi lại:</span>
                        Mua bán ô tô, xe máy có đồ bền cao, giá cả hợp lý, giấy tờ đầy đủ.
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800">Đồ điện tử, công nghệ:</span>
                        Điện thoại, máy tính, laptop, tivi, tủ lạnh, máy giặt, điều hòa, các thiết bị gia dụng chính hãng, giá rẻ.
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800">Thú cưng, cây cảnh:</span>
                        Chó, mèo, chim cảnh, cây cảnh, hồ cá và nhiều loại thú cưng khác.
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800">Việc làm, tuyển dụng:</span>
                        Hàng ngàn tin tuyển dụng việc làm part-time, full-time từ các công ty, doanh nghiệp uy tín trên toàn quốc.
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800">Đồ dùng văn phòng:</span>
                        Bàn ghế, tủ tài liệu, máy in, máy photo, máy hủy giấy và các thiết bị văn phòng khác.
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800">Thời trang, mỹ phẩm:</span>
                        Quần áo, giày dép, túi xách, trang sức, mỹ phẩm chính hãng, hàng hiệu.
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800">Mẹ và bé:</span>
                        Đồ dùng cho mẹ bầu, em bé, đồ chơi trẻ em, xe đẩy, giường cũi với giá cả phải chăng.
                    </p>

                    <p>
                        <span class="font-semibold text-gray-800">Thực phẩm, đồ uống:</span>
                        Đặc sản vùng miền, đồ khô, đồ tươi sống, đồ uống các loại.
                    </p>

                    <p>
                        Với những ưu điểm vượt trội, AptechShop hứa hẹn sẽ là người bạn đồng hành đáng tin cậy cho mọi người dùng Việt Nam
                        trong việc mua bán, trao đổi hàng hóa. Chúng tôi không ngừng cải thiện chất lượng dịch vụ,
                        mở rộng danh mục sản phẩm và nâng cao trải nghiệm người dùng để mang lại giá trị tốt nhất cho cộng đồng.
                    </p>
                </div>

                <div class="mt-5 text-center">
                    <button type="button"
                        id="toggle-intro-btn"
                        onclick="document.getElementById('intro-more').classList.toggle('hidden'); 
                                     this.textContent = this.textContent === 'Mở rộng' ? 'Thu gọn' : 'Mở rộng';"
                        class="px-6 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-full hover:bg-gray-50 hover:border-orange-400 hover:text-orange-600 transition-colors">
                        Mở rộng
                    </button>
                </div>
            </div>
        </section>

        {{-- ==================== SECTION: TỪ KHÓA PHỔ BIẾN ==================== --}}
        <section class="mb-6">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">Từ khóa phổ biến</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach(['iPhone', 'Samsung', 'Laptop', 'Xe máy', 'Tủ lạnh', 'Máy giặt', 'Điều hòa', 'Tivi', 'Bàn ghế', 'Quần áo', 'Điện thoại cũ', 'MacBook', 'Xe đạp', 'Đồ gia dụng', 'Áo phông', 'Máy tính', 'Xe máy', 'xe điện', 'Quạt', 'Quần jean', 'Quần đùi', 'Quần ống rộng'] as $keyword)
                    <a href="{{ route('home', ['keyword' => $keyword]) }}"
                        class="bg-gray-50 border border-gray-200 text-gray-700 text-sm px-3 py-1.5 rounded-full hover:border-orange-400 hover:text-orange-600 hover:bg-orange-50 transition-colors">
                        {{ $keyword }}
                    </a>
                    @endforeach
                </div>
            </div>
        </section>

    </div>
</div>

{{-- ==================== SECTION: TẠI SAO CHỌN ==================== --}}
<section class="bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500">
    <div class="max-w-7xl mx-auto px-4 py-14">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white text-center mb-3 drop-shadow-sm">
            Tại sao chọn AptechShop?
        </h2>
        <p class="text-center text-white/90 mb-12 max-w-2xl mx-auto">
            Nền tảng mua bán đồ cũ uy tín, an toàn và tiện lợi — được hàng triệu người Việt tin dùng mỗi ngày
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- An toàn & Uy tín --}}
            <div class="text-center bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 transition-all">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-white flex items-center justify-center shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-3">An toàn & Uy tín</h3>
                <p class="text-sm text-white/90 leading-relaxed">
                    Hệ thống xác thực người bán chặt chẽ, đảm bảo mọi giao dịch đều an toàn.
                    Cam kết bảo vệ quyền lợi người mua, hoàn tiền 100% nếu có vấn đề phát sinh.
                    Hàng ngàn người dùng tin tưởng và giao dịch mỗi ngày.
                </p>
            </div>

            {{-- Nhanh chóng --}}
            <div class="text-center bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 transition-all">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-white flex items-center justify-center shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-3">Nhanh chóng & Tiện lợi</h3>
                <p class="text-sm text-white/90 leading-relaxed">
                    Đăng tin miễn phí chỉ trong 30 giây, không giới hạn số lượng tin đăng.
                    Kết nối người mua và người bán tức thì qua chat, gọi điện.
                    Hỗ trợ đăng tin qua app, duyệt tin tự động, giao diện thân thiện dễ sử dụng.
                </p>
            </div>

            {{-- Cộng đồng lớn --}}
            <div class="text-center bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 transition-all">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-white flex items-center justify-center shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-3">Cộng đồng lớn mạnh</h3>
                <p class="text-sm text-white/90 leading-relaxed">
                    Hơn 2 triệu người dùng đăng ký và sử dụng thường xuyên.
                    Hàng trăm ngàn giao dịch thành công mỗi tháng trên toàn quốc.
                    Cộng đồng người bán - người mua sôi động, uy tín, chất lượng.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ==================== JAVASCRIPT: XỬ LÝ ==================== --}}
<script>
    // ==================== SORT SẢN PHẨM KHÔNG RESET TRANG ====================
    function sortProducts(sortValue) {
        // Lấy URL hiện tại
        const url = new URL(window.location.href);

        // Cập nhật param sort
        url.searchParams.set('sort', sortValue);

        // Reset về page 1 khi sort
        url.searchParams.set('page', '1');

        // Lưu scroll position
        const scrollPosition = window.scrollY;

        // Fetch dữ liệu mới (AJAX)
        fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => response.text())
            .then(html => {
                // Parse HTML mới
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');

                // Lấy phần sản phẩm mới
                const newProductsSection = newDoc.querySelector('#products-section');
                const currentProductsSection = document.querySelector('#products-section');

                if (newProductsSection && currentProductsSection) {
                    // Thay thế nội dung
                    currentProductsSection.innerHTML = newProductsSection.innerHTML;

                    // Cập nhật URL không reload
                    history.pushState(null, '', url.toString());

                    // Cuộn đến phần sản phẩm (không reset về đầu trang)
                    currentProductsSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            })
            .catch(err => {
                console.error('Sort error:', err);
                // Fallback: reload trang bình thường
                window.location.href = url.toString();
            });
    }

    // ==================== CATEGORY SLIDER ====================
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.getElementById('category-scroll');
        if (!slider) return;

        let isDown = false;
        let startX;
        let scrollLeft;

        // Mouse events
        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });

        // Prevent click when dragging
        slider.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', (e) => {
                if (Math.abs(slider.scrollLeft - scrollLeft) > 5) {
                    e.preventDefault();
                }
            });
        });
    });
</script>

@endsection