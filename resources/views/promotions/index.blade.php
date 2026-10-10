@extends('layouts.app')
@section('title', 'Khuyến mãi - Kênh người bán')

@section('content')
<div class="flex flex-col lg:flex-row gap-6">
    @include('seller.partials.sidebar')

    <div class="flex-1 min-w-0 space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Khuyến mãi</h1>
                <p class="text-xs text-gray-500 mt-0.5">Quản lý các chương trình quảng bá sản phẩm</p>
            </div>
            <a href="{{ route('seller.promotions.create') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2 rounded-lg transition-colors w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tạo khuyến mãi
            </a>
        </div>

        @if($promotions->isEmpty())
            {{-- Empty state --}}
            <div class="bg-white rounded-xl border border-gray-100 py-20 text-center">
                <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-orange-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-orange-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                    </svg>
                </div>
                <p class="text-gray-700 font-semibold mb-1">Chưa có khuyến mãi nào</p>
                <p class="text-sm text-gray-400 mb-5">Tạo chương trình khuyến mãi để thu hút người mua</p>
                <a href="{{ route('seller.promotions.create') }}"
                   class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tạo khuyến mãi ngay
                </a>
            </div>
        @else
            {{-- Stats summary --}}
            @php
                $totalActive = $promotions->where('status', 'active')->count();
                $totalExpired = $promotions->where('status', 'expired')->count();
                $totalCancelled = $promotions->where('status', 'cancelled')->count();
            @endphp

            <div class="grid grid-cols-3 gap-3">
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Đang chạy</div>
                            <div class="text-lg font-bold text-gray-800">{{ $totalActive }}</div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Hết hạn</div>
                            <div class="text-lg font-bold text-gray-800">{{ $totalExpired }}</div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Đã hủy</div>
                            <div class="text-lg font-bold text-gray-800">{{ $totalCancelled }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 text-left border-b border-gray-100">
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wide">Sản phẩm</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wide">Loại</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wide">Giá KM</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wide">Thời gian</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wide">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($promotions as $promotion)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    {{-- Sản phẩm --}}
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                                                @if($promotion->product && $promotion->product->images->first())
                                                    <img src="{{ asset('storage/' . $promotion->product->images->first()->path) }}"
                                                         alt="{{ $promotion->product->title }}"
                                                         class="w-full h-full object-cover">
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                    </svg>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-sm font-medium text-gray-800 line-clamp-1">
                                                    {{ $promotion->product->title ?? '—' }}
                                                </div>
                                                <div class="text-xs text-gray-400 mt-0.5">
                                                    #{{ $promotion->id }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Loại --}}
                                    <td class="px-4 py-3">
                                        @php
                                            $typeConfig = [
                                                'boost'     => ['label' => 'Boost',     'color' => 'bg-blue-50 text-blue-700 border-blue-200',      'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                                                'featured'  => ['label' => 'Featured',  'color' => 'bg-amber-50 text-amber-700 border-amber-200',   'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                                                'highlight' => ['label' => 'Highlight', 'color' => 'bg-pink-50 text-pink-700 border-pink-200',      'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
                                            ];
                                            $cfg = $typeConfig[$promotion->promotion_type] ?? ['label' => $promotion->promotion_type, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'];
                                        @endphp
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $cfg['color'] }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $cfg['icon'] }}"/>
                                            </svg>
                                            {{ $cfg['label'] }}
                                        </span>
                                    </td>

                                    {{-- Giá KM --}}
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-bold text-red-600">
                                            {{ number_format($promotion->price, 0, ',', '.') }}đ
                                        </div>
                                    </td>

                                    {{-- Thời gian --}}
                                    <td class="px-4 py-3">
                                        <div class="text-xs text-gray-500">
                                            <div class="flex items-center gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                {{ $promotion->start_at->format('d/m/Y') }}
                                            </div>
                                            <div class="text-[10px] text-gray-400 ml-4">→ {{ $promotion->end_at->format('d/m/Y') }}</div>
                                        </div>
                                    </td>

                                    {{-- Trạng thái --}}
                                    <td class="px-4 py-3">
                                        @php
                                            $statusLabels = [
                                                'pending'   => 'Chờ duyệt',
                                                'active'    => 'Đang chạy',
                                                'expired'   => 'Hết hạn',
                                                'cancelled' => 'Đã hủy',
                                            ];
                                            $statusColors = [
                                                'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                                'active'    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'expired'   => 'bg-gray-100 text-gray-600 border-gray-200',
                                                'cancelled' => 'bg-red-50 text-red-600 border-red-200',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-xs font-semibold
                                                     {{ $statusColors[$promotion->status] ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">
                                            @if($promotion->status === 'active')
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            @endif
                                            {{ $statusLabels[$promotion->status] ?? $promotion->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            @if($promotions->hasPages())
                <div>{{ $promotions->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection