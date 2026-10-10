@extends('layouts.moderator')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-bold text-gray-800">Chào {{ Auth::user()->username }} 👋</h1>
        <p class="text-xs text-gray-500 mt-0.5">Đây là bảng điều khiển kiểm duyệt viên</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('moderator.products.index') }}"
           class="bg-white rounded-xl border border-gray-200 p-5 hover:border-amber-300 hover:shadow-md transition-all">
            <div class="flex items-start justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                @if($stats['pending_products'] > 0)
                    <span class="text-[10px] font-semibold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Cần duyệt</span>
                @endif
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $stats['pending_products'] }}</div>
            <div class="text-xs text-gray-500 mt-1">Sản phẩm chờ duyệt</div>
        </a>

        <a href="{{ route('moderator.reports.index') }}"
           class="bg-white rounded-xl border border-gray-200 p-5 hover:border-red-300 hover:shadow-md transition-all">
            <div class="flex items-start justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-red-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                    </svg>
                </div>
                @if($stats['pending_reports'] > 0)
                    <span class="text-[10px] font-semibold text-red-600 bg-red-50 px-2 py-0.5 rounded-full">Khẩn cấp</span>
                @endif
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $stats['pending_reports'] }}</div>
            <div class="text-xs text-gray-500 mt-1">Báo cáo chờ xử lý</div>
        </a>

        <a href="{{ route('moderator.sellers.index') }}"
           class="bg-white rounded-xl border border-gray-200 p-5 hover:border-blue-300 hover:shadow-md transition-all">
            <div class="flex items-start justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-800">{{ $stats['pending_sellers'] }}</div>
            <div class="text-xs text-gray-500 mt-1">Người bán chờ duyệt</div>
        </a>
    </div>

    {{-- 2 Cột: Sản phẩm + Báo cáo --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Sản phẩm chờ duyệt --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-gray-800">Sản phẩm chờ duyệt</h2>
                </div>
                <a href="{{ route('moderator.products.index') }}"
                   class="text-xs text-blue-600 hover:text-blue-700 font-medium">Xem tất cả →</a>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($recentProducts as $product)
                    <div class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition-colors">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                     alt="{{ $product->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('moderator.products.show', $product->id) }}"
                               class="text-sm font-medium text-gray-800 hover:text-blue-600 transition-colors line-clamp-1">
                                {{ $product->title }}
                            </a>
                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ $product->seller->username ?? 'Seller' }}
                                · {{ number_format(round($product->price), 0, ',', '.') }}đ
                            </div>
                        </div>
                        <a href="{{ route('moderator.products.show', $product->id) }}"
                           class="text-xs font-medium text-white bg-blue-500 hover:bg-blue-600 px-3 py-1.5 rounded-lg transition-colors shrink-0">
                            Duyệt
                        </a>
                    </div>
                @empty
                    <div class="py-10 text-center text-sm text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 mx-auto text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Không có sản phẩm chờ duyệt
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Báo cáo chờ xử lý --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-gray-800">Báo cáo chờ xử lý</h2>
                </div>
                <a href="{{ route('moderator.reports.index') }}"
                   class="text-xs text-blue-600 hover:text-blue-700 font-medium">Xem tất cả →</a>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($recentReports as $report)
                    <div class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-gray-800 truncate">
                                {{ $report->reporter->username ?? 'User' }} báo cáo
                                @if($report->reportedUser)
                                    {{ $report->reportedUser->username }}
                                @elseif($report->product)
                                    sản phẩm
                                @endif
                            </div>
                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ ucfirst($report->reason) }} · {{ $report->created_at->diffForHumans(null, true) }}
                            </div>
                        </div>
                        <a href="{{ route('moderator.reports.show', $report->id) }}"
                           class="text-xs font-medium text-white bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded-lg transition-colors shrink-0">
                            Xử lý
                        </a>
                    </div>
                @empty
                    <div class="py-10 text-center text-sm text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 mx-auto text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Không có báo cáo nào
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl p-6 text-white shadow-md relative overflow-hidden">
        <div class="pointer-events-none absolute -right-4 -top-4 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative">
            <h3 class="text-base font-bold mb-2">⚡ Tác vụ nhanh</h3>
            <p class="text-xs text-white/80 mb-4">Các công việc cần ưu tiên xử lý</p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <a href="{{ route('moderator.products.index') }}"
                   class="bg-white/20 backdrop-blur rounded-lg p-3 hover:bg-white/30 transition-colors text-center">
                    <div class="text-2xl font-bold">{{ $stats['pending_products'] }}</div>
                    <div class="text-xs mt-0.5">Sản phẩm</div>
                </a>
                <a href="{{ route('moderator.reports.index') }}"
                   class="bg-white/20 backdrop-blur rounded-lg p-3 hover:bg-white/30 transition-colors text-center">
                    <div class="text-2xl font-bold">{{ $stats['pending_reports'] }}</div>
                    <div class="text-xs mt-0.5">Báo cáo</div>
                </a>
                <a href="{{ route('moderator.sellers.index') }}"
                   class="bg-white/20 backdrop-blur rounded-lg p-3 hover:bg-white/30 transition-colors text-center">
                    <div class="text-2xl font-bold">{{ $stats['pending_sellers'] }}</div>
                    <div class="text-xs mt-0.5">Người bán</div>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection