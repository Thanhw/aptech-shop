@extends('layouts.app')
@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="bg-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4">

        {{-- ==================== BREADCRUMB ==================== --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-orange-600 transition-colors">Trang chủ</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            @if(request('category'))
                @php $activeCat = $categories->firstWhere('id', request('category')); @endphp
                @if($activeCat)
                    <a href="{{ route('categories.index') }}" class="hover:text-orange-600 transition-colors">Danh mục</a>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="text-gray-800 font-medium">{{ $activeCat->name }}</span>
                @else
                    <span class="text-gray-800">Sản phẩm</span>
                @endif
            @else
                <span class="text-gray-800">Sản phẩm</span>
            @endif
        </nav>

        {{-- ==================== MAIN LAYOUT ==================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

            {{-- ==================== SIDEBAR FILTER ==================== --}}
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm lg:sticky lg:top-24">

                    {{-- Header --}}
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                            </div>
                            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Bộ lọc</h2>
                        </div>
                        @if(request()->hasAny(['keyword', 'category', 'min_price', 'max_price', 'condition', 'province']))
                            <a href="{{ route('products.index') }}"
                               class="text-xs text-red-500 hover:text-red-700 font-medium">
                                Xóa hết
                            </a>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('products.index') }}" id="filter-form">

                        {{-- Keyword hidden --}}
                        @if(request('keyword'))
                            <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                        @endif

                        {{-- ==================== DANH MỤC ==================== --}}
                        <div class="border-b border-gray-100">
                            <button type="button" onclick="toggleFilter('category-filter')"
                                    class="w-full flex items-center justify-between px-5 py-4 hover:bg-gray-50 transition-colors">
                                <span class="text-sm font-semibold text-gray-700">Danh mục</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div id="category-filter" class="px-5 pb-4 space-y-2 max-h-72 overflow-y-auto custom-scrollbar">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="category" value=""
                                           {{ !request('category') ? 'checked' : '' }}
                                           class="w-4 h-4 accent-orange-500">
                                    <span class="text-sm text-gray-700 group-hover:text-orange-600 flex-1">Tất cả</span>
                                </label>
                                @foreach($categories as $cat)
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="radio" name="category" value="{{ $cat->id }}"
                                               {{ request('category') == $cat->id ? 'checked' : '' }}
                                               class="w-4 h-4 accent-orange-500">
                                        <span class="text-sm text-gray-700 group-hover:text-orange-600 flex-1 truncate">{{ $cat->name }}</span>
                                        @if(isset($cat->products_count))
                                            <span class="text-xs text-gray-400 shrink-0">{{ $cat->products_count }}</span>
                                        @endif
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- ==================== KHOẢNG GIÁ ==================== --}}
                        <div class="border-b border-gray-100">
                            <button type="button" onclick="toggleFilter('price-filter')"
                                    class="w-full flex items-center justify-between px-5 py-4 hover:bg-gray-50 transition-colors">
                                <span class="text-sm font-semibold text-gray-700">Khoảng giá</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div id="price-filter" class="px-5 pb-4">
                                <div class="space-y-2 mb-4">
                                    @php
                                        $priceRanges = [
                                            ['label' => 'Tất cả',           'min' => null,       'max' => null],
                                            ['label' => 'Dưới 500.000đ',    'min' => 0,          'max' => 500000],
                                            ['label' => '500.000đ - 1 triệu','min' => 500000,     'max' => 1000000],
                                            ['label' => '1 - 5 triệu',      'min' => 1000000,    'max' => 5000000],
                                            ['label' => '5 - 10 triệu',     'min' => 5000000,    'max' => 10000000],
                                            ['label' => '10 - 20 triệu',    'min' => 10000000,   'max' => 20000000],
                                            ['label' => 'Trên 20 triệu',    'min' => 20000000,   'max' => null],
                                        ];
                                    @endphp

                                    @foreach($priceRanges as $range)
                                        @php
                                            $checked = ($range['min'] === null && $range['max'] === null && !request('min_price') && !request('max_price'))
                                                || ($range['min'] == request('min_price') && $range['max'] == request('max_price'))
                                                || ($range['min'] === 20000000 && request('min_price') == 20000000 && !request('max_price'));
                                        @endphp
                                        <label class="flex items-center gap-2 cursor-pointer group">
                                            <input type="radio" name="price_range" value="{{ $range['min'] }}-{{ $range['max'] }}"
                                                   {{ $checked ? 'checked' : '' }}
                                                   data-min="{{ $range['min'] }}" data-max="{{ $range['max'] }}"
                                                   onchange="setPriceRange({{ $range['min'] ?? 'null' }}, {{ $range['max'] ?? 'null' }})"
                                                   class="w-4 h-4 accent-orange-500">
                                            <span class="text-sm text-gray-700 group-hover:text-orange-600">{{ $range['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                {{-- Custom range --}}
                                <div class="pt-4 border-t border-gray-100">
                                    <div class="text-xs text-gray-500 mb-2">Hoặc nhập khoảng giá:</div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" name="min_price" id="min_price"
                                               value="{{ request('min_price') }}"
                                               placeholder="Từ"
                                               class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:border-orange-500">
                                        <span class="text-gray-400">-</span>
                                        <input type="number" name="max_price" id="max_price"
                                               value="{{ request('max_price') }}"
                                               placeholder="Đến"
                                               class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:border-orange-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ==================== TÌNH TRẠNG ==================== --}}
                        <div class="border-b border-gray-100">
                            <button type="button" onclick="toggleFilter('condition-filter')"
                                    class="w-full flex items-center justify-between px-5 py-4 hover:bg-gray-50 transition-colors">
                                <span class="text-sm font-semibold text-gray-700">Tình trạng</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div id="condition-filter" class="px-5 pb-4 space-y-2">
                                @php
                                    $conditions = [
                                        ['value' => '',           'label' => 'Tất cả'],
                                        ['value' => 'new',        'label' => 'Mới'],
                                        ['value' => 'like_new',   'label' => 'Như mới'],
                                        ['value' => 'used_good',  'label' => 'Đã dùng - Tốt'],
                                        ['value' => 'used_fair',  'label' => 'Đã dùng - Khá'],
                                    ];
                                @endphp
                                @foreach($conditions as $cond)
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="radio" name="condition" value="{{ $cond['value'] }}"
                                               {{ request('condition', '') === $cond['value'] ? 'checked' : '' }}
                                               class="w-4 h-4 accent-orange-500">
                                        <span class="text-sm text-gray-700 group-hover:text-orange-600">{{ $cond['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- ==================== KHU VỰC ==================== --}}
                        <div class="border-b border-gray-100">
                            <button type="button" onclick="toggleFilter('province-filter')"
                                    class="w-full flex items-center justify-between px-5 py-4 hover:bg-gray-50 transition-colors">
                                <span class="text-sm font-semibold text-gray-700">Khu vực</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div id="province-filter" class="px-5 pb-4">
                                <select name="province"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-500">
                                    <option value="">Tất cả khu vực</option>
                                    @foreach($provinces ?? [] as $p)
                                        <option value="{{ $p }}" {{ request('province') == $p ? 'selected' : '' }}>
                                            {{ $p }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- ==================== APPLY BUTTON ==================== --}}
                        <div class="p-5">
                            <button type="submit"
                                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-colors shadow-sm">
                                Áp dụng bộ lọc
                            </button>
                        </div>
                    </form>
                </div>
            </aside>

            {{-- ==================== PRODUCT LIST ==================== --}}
            <div class="lg:col-span-3">

                {{-- ==================== HEADER ==================== --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-base font-bold text-gray-800">
                                @if(request('keyword'))
                                    Kết quả cho "{{ request('keyword') }}"
                                @elseif(request('category'))
                                    Danh mục sản phẩm
                                @else
                                    Tất cả sản phẩm
                                @endif
                            </h1>
                            <p class="text-xs text-gray-500 mt-0.5">
                                <strong class="text-gray-700">{{ $products->total() }}</strong> sản phẩm
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="text-xs text-gray-500">Sắp xếp:</label>
                        <select onchange="window.location.href=this.value"
                                class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:border-orange-500 cursor-pointer bg-white">
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}"
                                    {{ request('sort') === 'newest' || !request('sort') ? 'selected' : '' }}>Mới nhất</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}"
                                    {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Giá thấp đến cao</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}"
                                    {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Giá cao đến thấp</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'views']) }}"
                                    {{ request('sort') === 'views' ? 'selected' : '' }}>Xem nhiều nhất</option>
                        </select>
                    </div>
                </div>

                {{-- ==================== ACTIVE FILTERS ==================== --}}
                @if(request()->hasAny(['keyword', 'category', 'min_price', 'max_price', 'condition', 'province']))
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-3 mb-4 flex items-center gap-2 flex-wrap">
                        <span class="text-xs text-gray-500">Đang lọc:</span>

                        {{-- Danh mục --}}
                        @if(request('category'))
                            @php $activeCategory = $categories->firstWhere('id', request('category')); @endphp
                            @if($activeCategory)
                                <span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-700 text-xs font-medium px-3 py-1.5 rounded-full border border-orange-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                    </svg>
                                    {{ $activeCategory->name }}
                                    <a href="{{ request()->fullUrlWithoutQuery(['category', 'page']) }}"
                                       class="hover:text-orange-900 ml-0.5 font-bold">✕</a>
                                </span>
                            @endif
                        @endif

                        {{-- Giá --}}
                        @if(request('min_price') || request('max_price'))
                            <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 text-xs font-medium px-3 py-1.5 rounded-full border border-red-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                @if(request('min_price') && request('max_price'))
                                    {{ number_format(request('min_price'), 0, ',', '.') }}đ - {{ number_format(request('max_price'), 0, ',', '.') }}đ
                                @elseif(request('min_price'))
                                    Từ {{ number_format(request('min_price'), 0, ',', '.') }}đ
                                @else
                                    Đến {{ number_format(request('max_price'), 0, ',', '.') }}đ
                                @endif
                                <a href="{{ request()->fullUrlWithoutQuery(['min_price', 'max_price', 'page']) }}"
                                   class="hover:text-red-900 ml-0.5 font-bold">✕</a>
                            </span>
                        @endif

                        {{-- Tình trạng --}}
                        @if(request('condition'))
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-medium px-3 py-1.5 rounded-full border border-emerald-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                @php
                                    $conditionLabels = [
                                        'new' => 'Mới',
                                        'like_new' => 'Như mới',
                                        'used_good' => 'Đã dùng - Tốt',
                                        'used_fair' => 'Đã dùng - Khá',
                                    ];
                                @endphp
                                {{ $conditionLabels[request('condition')] ?? request('condition') }}
                                <a href="{{ request()->fullUrlWithoutQuery(['condition', 'page']) }}"
                                   class="hover:text-emerald-900 ml-0.5 font-bold">✕</a>
                            </span>
                        @endif

                        {{-- Khu vực --}}
                        @if(request('province'))
                            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-medium px-3 py-1.5 rounded-full border border-blue-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ request('province') }}
                                <a href="{{ request()->fullUrlWithoutQuery(['province', 'page']) }}"
                                   class="hover:text-blue-900 ml-0.5 font-bold">✕</a>
                            </span>
                        @endif

                        {{-- Từ khóa --}}
                        @if(request('keyword'))
                            <span class="inline-flex items-center gap-1.5 bg-purple-50 text-purple-700 text-xs font-medium px-3 py-1.5 rounded-full border border-purple-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                "{{ request('keyword') }}"
                                <a href="{{ request()->fullUrlWithoutQuery(['keyword', 'page']) }}"
                                   class="hover:text-purple-900 ml-0.5 font-bold">✕</a>
                            </span>
                        @endif

                        {{-- Sort --}}
                        @if(request('sort') && request('sort') !== 'newest')
                            <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-700 text-xs font-medium px-3 py-1.5 rounded-full border border-gray-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                @if(request('sort') === 'price_asc') Giá thấp → cao
                                @elseif(request('sort') === 'price_desc') Giá cao → thấp
                                @elseif(request('sort') === 'views') Xem nhiều nhất
                                @endif
                                <a href="{{ request()->fullUrlWithoutQuery(['sort', 'page']) }}"
                                   class="hover:text-gray-900 ml-0.5 font-bold">✕</a>
                            </span>
                        @endif

                        <a href="{{ route('products.index') }}"
                           class="text-xs text-red-500 hover:text-red-700 font-semibold ml-auto flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Xóa tất cả
                        </a>
                    </div>
                @endif

                {{-- ==================== PRODUCT GRID ==================== --}}
                @if($products->isEmpty())
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-20 text-center">
                        <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-50 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <p class="text-gray-700 font-semibold mb-1">Không tìm thấy sản phẩm nào</p>
                        <p class="text-sm text-gray-400 mb-5">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
                        <a href="{{ route('products.index') }}"
                           class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Xem tất cả sản phẩm
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach($products as $product)
                            <a href="{{ route('products.show', $product->id) }}"
                               class="group bg-white rounded-xl border overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all
                                      {{ $product->priority_badge ? 'border-orange-300 shadow-md' : 'border-gray-200' }}">

                                {{-- Image --}}
                                <div class="relative aspect-square bg-gray-100 overflow-hidden">
                                    @if($product->images->first())
                                        <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                             alt="{{ $product->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                             loading="lazy">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                    @endif

                                    {{-- Badge tình trạng --}}
                                    @if($product->condition_badge)
                                        <span class="absolute top-2 left-2 {{ $product->condition_badge['color'] }} text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">
                                            {{ $product->condition_badge['label'] }}
                                        </span>
                                    @endif

                                    {{-- Badge ưu tiên --}}
                                    @if($product->priority_badge)
                                        <span class="absolute top-2 right-2 {{ $product->priority_badge['color'] }} text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">
                                            {{ $product->priority_badge['label'] }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Info --}}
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

                                    <div class="mt-1.5 flex items-center justify-between text-xs text-gray-400">
                                        <span class="truncate">
                                            {{ $product->location_district ?? $product->location_province ?? 'Chưa xác định' }}
                                        </span>
                                        <span class="shrink-0 ml-2">
                                            {{ $product->created_at->diffForHumans(null, true) }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    {{-- ==================== PAGINATION ==================== --}}
                    <div class="mt-6">
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ==================== JAVASCRIPT ==================== --}}
<script>
    /* ============================================
       TOGGLE FILTER SECTIONS
       ============================================ */
    function toggleFilter(id) {
        const el = document.getElementById(id);
        if (el) el.classList.toggle('hidden');
    }

    /* ============================================
       SET PRICE RANGE
       ============================================ */
    function setPriceRange(min, max) {
        document.getElementById('min_price').value = min ?? '';
        document.getElementById('max_price').value = max ?? '';
    }

    /* ============================================
       AUTO-SUBMIT FORM KHI CHỌN RADIO (giữ filter khác)
       ============================================ */
    document.querySelectorAll('input[type="radio"][name="category"], input[type="radio"][name="condition"], input[type="radio"][name="price_range"]').forEach(radio => {
        radio.addEventListener('change', function () {
            // Xử lý price_range: set vào input ẩn trước khi submit
            if (this.name === 'price_range') {
                const value = this.value;
                if (value && value !== 'null-null') {
                    const [min, max] = value.split('-');
                    document.getElementById('min_price').value = min === 'null' ? '' : min;
                    document.getElementById('max_price').value = max === 'null' ? '' : max;
                } else {
                    document.getElementById('min_price').value = '';
                    document.getElementById('max_price').value = '';
                }
            }

            document.getElementById('filter-form').submit();
        });
    });

    /* ============================================
       AUTO-SUBMIT KHI ĐỔI PROVINCE
       ============================================ */
    document.querySelector('select[name="province"]')?.addEventListener('change', function () {
        document.getElementById('filter-form').submit();
    });
</script>
@endsection