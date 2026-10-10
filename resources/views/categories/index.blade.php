@extends('layouts.app')
@section('title', 'Danh mục sản phẩm')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:py-12">
    <!-- Breadcrumbs -->
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8 font-medium">
        <a href="{{ route('home') }}" class="hover:text-orange-600 flex items-center gap-1.5 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            Trang chủ
        </a>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 text-gray-300">
            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
        </svg>
        <span class="text-gray-900">Danh mục</span>
    </nav>

    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-2">Danh mục sản phẩm</h1>
        <p class="text-base text-gray-500">Khám phá hàng ngàn sản phẩm theo các danh mục được chọn lọc dành riêng cho bạn.</p>
    </div>

    @if($categories->isEmpty())
    <!-- Empty State -->
    <div class="bg-white rounded-2xl border border-dashed border-gray-200 py-20 text-center flex flex-col items-center justify-center">
        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-gray-400">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900">Chưa có danh mục nào</h3>
        <p class="text-gray-500 mt-1">Các danh mục sản phẩm sẽ xuất hiện tại đây.</p>
    </div>
    @else
    <!-- Main Categories Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-6">
        @foreach($categories as $category)
        <a href="{{ route('categories.show', $category) }}"
            class="group relative bg-white rounded-2xl p-6 flex flex-col items-center justify-center text-center transition-all duration-300 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 border border-gray-100 hover:border-orange-200 overflow-hidden">
            
            <!-- Hover Gradient Background -->
            <div class="absolute inset-0 bg-gradient-to-b from-orange-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            <div class="relative z-10 w-full flex flex-col items-center">
                @if($category->icon)
                <div class="w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center mb-4 transition-transform duration-300 group-hover:scale-110">
                    <img src="{{ asset('storage/' . $category->icon) }}"
                        alt="{{ $category->name }}"
                        class="w-full h-full object-contain drop-shadow-sm">
                </div>
                @elseif($category->image)
                <div class="w-16 h-16 sm:w-20 sm:h-20 mb-4 overflow-hidden rounded-xl shadow-sm transition-transform duration-300 group-hover:scale-105 group-hover:shadow-md">
                    <img src="{{ asset('storage/' . $category->image) }}"
                        alt="{{ $category->name }}"
                        class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-orange-50/80 rounded-xl flex items-center justify-center mb-4 text-orange-400 group-hover:bg-orange-100 group-hover:text-orange-500 transition-colors duration-300 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 sm:w-10 sm:h-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                </div>
                @endif

                <div class="font-bold text-gray-800 group-hover:text-orange-600 transition-colors line-clamp-2 w-full text-sm sm:text-base">
                    {{ $category->name }}
                </div>
                <div class="text-xs sm:text-sm text-gray-500 mt-1.5 font-medium bg-gray-50 px-2.5 py-1 rounded-full group-hover:bg-orange-50 group-hover:text-orange-600 transition-colors">
                    {{ $category->total_products ?? 0 }} sản phẩm
                </div>
            </div>
        </a>
        @endforeach
    </div>

    @php
    $parentsWithChildren = $categories->filter(fn($c) => $c->children->count() > 0);
    @endphp

    @if($parentsWithChildren->count() > 0)
    <!-- Nested Categories / Popular Categories -->
    <div class="mt-16">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-100 to-orange-50 flex items-center justify-center text-orange-600 shadow-sm border border-orange-100">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.866 8.21 8.21 0 003 2.48z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Danh mục nổi bật</h2>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($parentsWithChildren as $parent)
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow duration-300 relative overflow-hidden group">
                <!-- Decorative top border -->
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-300 to-orange-100 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <h3 class="font-bold text-lg text-gray-900 mb-5 flex items-center">
                    {{ $parent->name }}
                    <span class="h-px flex-1 bg-gray-100 ml-4"></span>
                </h3>
                
                <div class="flex flex-wrap gap-2.5">
                    @foreach($parent->children as $child)
                    <a href="{{ route('categories.show', $child) }}"
                        class="group/child inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-xl hover:border-orange-400 hover:text-orange-600 hover:bg-orange-50 transition-all shadow-sm hover:shadow">
                        {{ $child->name }}
                        <span class="px-1.5 py-0.5 rounded-md bg-gray-100 text-gray-500 text-xs font-semibold group-hover/child:bg-orange-200 group-hover/child:text-orange-700 transition-colors">
                            {{ $child->products_count ?? 0 }}
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    
    @endif
</div>
@endsection