@extends('layouts.app')
@section('title', $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- ==================== BREADCRUMB ==================== --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-orange-600 transition-colors">Trang chủ</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <a href="{{ route('categories.index') }}" class="hover:text-orange-600 transition-colors">Danh mục</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        @if($category->parent)
            <a href="{{ route('categories.show', $category->parent) }}" class="hover:text-orange-600 transition-colors">
                {{ $category->parent->name }}
            </a>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        @endif
        <span class="text-gray-800 font-medium">{{ $category->name }}</span>
    </nav>

    {{-- ==================== HEADER ==================== --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6 flex items-center gap-4 flex-wrap">
        {{-- Category image/icon --}}
        <div class="w-16 h-16 rounded-xl bg-orange-50 border border-orange-100 overflow-hidden shrink-0 flex items-center justify-center">
            @if($category->icon)
                <img src="{{ asset('storage/' . $category->icon) }}"
                     alt="{{ $category->name }}"
                     class="w-10 h-10 object-contain">
            @elseif($category->image)
                <img src="{{ asset('storage/' . $category->image) }}"
                     alt="{{ $category->name }}"
                     class="w-full h-full object-cover">
            @else
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
            @endif
        </div>

        {{-- Info --}}
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl font-bold text-gray-800 truncate">{{ $category->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">
                <strong class="text-gray-700">{{ $products->total() }}</strong> sản phẩm trong danh mục này
            </p>
            @if($category->description)
                <p class="text-xs text-gray-400 mt-1 line-clamp-2">{{ $category->description }}</p>
            @endif
        </div>

        {{-- Count badge --}}
        @if($products->total() > 0)
            <div class="hidden sm:flex items-center gap-2 px-4 py-2 bg-orange-50 border border-orange-200 rounded-xl shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span class="text-sm font-bold text-orange-700">{{ $products->total() }}</span>
            </div>
        @endif
    </div>

    {{-- ==================== CHILD CATEGORIES ==================== --}}
    @if($category->children && $category->children->count() > 0)
        <div class="mb-6 flex flex-wrap gap-2">
            @foreach($category->children as $child)
                <a href="{{ route('categories.show', $child) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-gray-200 rounded-full text-sm text-gray-700 hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                    {{ $child->name }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- ==================== PRODUCT LIST ==================== --}}
    @if($products->isEmpty())
        {{-- Empty state --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-20 text-center">
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <p class="text-gray-700 font-semibold mb-1">Chưa có sản phẩm nào</p>
            <p class="text-sm text-gray-400 mb-5">Danh mục này hiện chưa có sản phẩm nào được đăng bán</p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Khám phá sản phẩm khác
            </a>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($products as $product)
                @php
                    $fullLocation = implode(', ', array_filter([
                        $product->location_ward,
                        $product->location_district,
                        $product->location_province,
                    ])) ?: 'Chưa xác định';
                @endphp

                <a href="{{ route('products.show', $product->id) }}"
                   class="group bg-white rounded-xl border overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all
                          {{ $product->priority_badge ? 'border-orange-300 shadow-md' : 'border-gray-200' }}">

                    {{-- ẢNH --}}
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

                    {{-- THÔNG TIN --}}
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
                            <span class="truncate min-w-0" title="{{ $fullLocation }}">
                                {{ $fullLocation }}
                            </span>
                            <span class="shrink-0 ml-2">
                                {{ $product->created_at->diffForHumans(null, true) }}
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $products->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection