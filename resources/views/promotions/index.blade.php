@extends('layouts.app')
@section('title', 'Khuyến mãi - Kênh người bán')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">🎁 Khuyến mãi</h1>
        <a href="{{ route('seller.promotions.create') }}"
            class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-full transition-colors">
            + Tạo khuyến mãi
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
        {{ session('error') }}
    </div>
    @endif

    @if($promotions->isEmpty())
    <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
        <p class="text-5xl mb-4">🎁</p>
        <p class="mb-4">Bạn chưa có khuyến mãi nào.</p>
        <a href="{{ route('seller.promotions.create') }}" class="text-orange-500 hover:text-orange-600 font-medium">
            Tạo khuyến mãi ngay
        </a>
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Sản phẩm</th>
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Loại</th>
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Giá KM</th>
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Thời gian</th>
                        <th class="px-4 py-3 text-sm font-semibold text-gray-700">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($promotions as $promotion)
                    <tr class="hover:bg-gray-50">
                        {{-- Sản phẩm --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                                    @if($promotion->product && $promotion->product->images->first())
                                    <img src="{{ asset('storage/' . $promotion->product->images->first()->path) }}"
                                        alt="{{ $promotion->product->title }}"
                                        class="w-full h-full object-cover">
                                    @else
                                    📦
                                    @endif
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-800 line-clamp-1">
                                        {{ $promotion->product->title ?? '—' }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Loại --}}
                        <td class="px-4 py-3">
                            <span class="text-sm text-gray-600">
                                @if($promotion->promotion_type === 'boost')
                                🚀 Boost
                                @elseif($promotion->promotion_type === 'featured')
                                ⭐ Featured
                                @elseif($promotion->promotion_type === 'highlight')
                                ✨ Highlight
                                @else
                                {{ $promotion->promotion_type }}
                                @endif
                            </span>
                        </td>

                        {{-- Giá KM --}}
                        <td class="px-4 py-3">
                            <span class="text-sm font-bold text-red-600">
                                {{ number_format($promotion->price, 0, ',', '.') }}đ
                            </span>
                        </td>

                        {{-- Thời gian --}}
                        <td class="px-4 py-3 text-sm text-gray-500">
                            <div>{{ $promotion->start_at->format('d/m/Y') }}</div>
                            <div class="text-xs">đến {{ $promotion->end_at->format('d/m/Y') }}</div>
                        </td>

                        {{-- Trạng thái --}}
                        <td class="px-4 py-3">
                            @php
                            $statusLabels = [
                            'active' => 'Đang chạy',
                            'expired' => 'Hết hạn',
                            'cancelled' => 'Đã hủy',
                            ];
                            $statusColors = [
                            'active' => 'bg-green-100 text-green-700',
                            'expired' => 'bg-gray-100 text-gray-500',
                            'cancelled' => 'bg-red-100 text-red-600',
                            ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$promotion->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $statusLabels[$promotion->status] ?? $promotion->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $promotions->links() }}
    </div>
    @endif
</div>
@endsection