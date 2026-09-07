@extends('layouts.app')
@section('title', 'Danh sách cửa hàng')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🏪 Cửa hàng nổi bật</h1>

    @if($stores->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            <p class="text-5xl mb-4">🏪</p>
            <p class="mb-4">Chưa có cửa hàng nào.</p>
            <a href="{{ route('home') }}" class="text-orange-500 hover:text-orange-600 font-medium">
                Khám phá sản phẩm ngay
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($stores as $store)
                <a href="{{ route('stores.show', $store) }}"
                   class="group bg-white rounded-xl border border-gray-100 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center text-2xl overflow-hidden shrink-0">
                            @if($store->logo)
                                <img src="{{ asset('storage/' . $store->logo) }}" 
                                     alt="{{ $store->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                🏪
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="font-semibold text-gray-800 group-hover:text-orange-600 truncate">
                                {{ $store->name }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $store->products_count ?? 0 }} sản phẩm
                            </div>
                        </div>
                    </div>
                    
                    @if($store->description)
                        <p class="text-sm text-gray-600 line-clamp-2 mb-3">
                            {{ $store->description }}
                        </p>
                    @endif
                    
                    <div class="flex items-center justify-between text-xs text-gray-500 pt-3 border-t border-gray-100">
                        <span>⭐ {{ number_format($store->rating_avg ?? 0, 1) }}</span>
                        <span>📦 {{ $store->total_sales ?? 0 }} đã bán</span>
                    </div>
                </a>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $stores->links() }}
        </div>
    @endif
</div>
@endsection