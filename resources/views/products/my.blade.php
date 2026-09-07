@extends('layouts.app')
@section('title', 'Quản lý sản phẩm - Kênh người bán')

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <h1 class="text-xl font-bold text-gray-800">Quản lý sản phẩm</h1>
                <a href="{{ route('seller.products.create') }}"
                   class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-full transition-colors w-fit">
                    <span>+</span> Đăng sản phẩm mới
                </a>
            </div>

            <div class="flex gap-2 overflow-x-auto pb-1 mb-4">
                @php 
                    $tabs = [
                        '' => 'Tất cả', 
                        'active' => 'Đang hiển thị', 
                        'pending' => 'Chờ duyệt', 
                        'sold' => 'Đã bán', 
                        'hidden' => 'Đã ẩn',
                        'draft' => 'Nháp',
                        'expired' => 'Hết hạn'
                    ]; 
                @endphp
                @foreach($tabs as $value => $label)
                    <a href="{{ route('seller.products.index', $value ? ['status' => $value] : []) }}"
                       class="shrink-0 px-4 py-1.5 rounded-full text-sm font-medium border
                              {{ request('status', '') === $value ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-700 border-gray-200 hover:border-orange-400' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                @forelse($products as $product)
                    <div class="flex items-center gap-4 p-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                        <div class="w-16 h-16 rounded-lg bg-gray-100 shrink-0 flex items-center justify-center overflow-hidden">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}" 
                                     alt="{{ $product->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-2xl">📦</span>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <a href="{{ route('products.show', $product->id) }}" 
                               class="text-sm font-semibold text-gray-800 hover:text-orange-600 line-clamp-1">
                                {{ $product->title }}
                            </a>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-red-600 font-bold text-sm">{{ number_format($product->price) }}đ</span>
                                @if($product->original_price && $product->original_price > $product->price)
                                    <span class="text-gray-400 text-xs line-through">{{ number_format($product->original_price) }}đ</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400 mt-1">
                                👁️ {{ $product->views }} lượt xem · {{ $product->created_at->diffForHumans() }}
                            </div>
                        </div>

                        @php
                            $statusLabels = [
                                'draft' => 'Nháp',
                                'pending' => 'Chờ duyệt',
                                'active' => 'Đang bán',
                                'sold' => 'Đã bán',
                                'expired' => 'Hết hạn',
                                'hidden' => 'Đã ẩn',
                            ];
                            $statusClasses = [
                                'draft' => 'bg-gray-100 text-gray-500',
                                'pending' => 'bg-amber-50 text-amber-700',
                                'active' => 'bg-green-50 text-green-700',
                                'sold' => 'bg-indigo-50 text-indigo-700',
                                'expired' => 'bg-purple-50 text-purple-700',
                                'hidden' => 'bg-red-50 text-red-600',
                            ];
                        @endphp
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0 {{ $statusClasses[$product->status] ?? 'bg-gray-100 text-gray-500' }}">
                            {{ $statusLabels[$product->status] ?? $product->status }}
                        </span>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('seller.products.edit', $product->id) }}"
                               class="text-sm font-medium text-gray-600 hover:text-orange-600 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-orange-300">
                                Sửa
                            </a>
                            <form action="{{ route('seller.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-100 hover:border-red-300">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-16 text-center text-gray-500">Không có sản phẩm nào ở trạng thái này.</div>
                @endforelse
            </div>
            
            <div class="mt-4">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@endsection