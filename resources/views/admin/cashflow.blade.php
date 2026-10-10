@extends('layouts.admin')
@section('title', 'Dòng tiền')

@section('content')
<div class="space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Dòng tiền & Doanh thu</h1>
            <p class="text-xs text-gray-500 mt-0.5">Theo dõi doanh thu, phí nền tảng và giao dịch hệ thống</p>
        </div>
        <div class="text-xs text-gray-400 flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Cập nhật: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    {{-- ==================== 4 STATS CHÍNH ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Tổng doanh thu --}}
        <div class="bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl p-5 text-white shadow-md relative overflow-hidden">
            <div class="pointer-events-none absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10 blur-2xl"></div>
            <div class="relative">
                <div class="flex items-center gap-2 text-xs text-white/80 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Tổng doanh thu
                </div>
                <div class="text-xl font-bold">{{ number_format(round($totalRevenue), 0, ',', '.') }}đ</div>
            </div>
        </div>

        {{-- Tổng giá trị đơn hàng --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-indigo-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <span class="text-[10px] font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full uppercase">Orders</span>
            </div>
            <div class="text-xl font-bold text-gray-800">{{ number_format(round($totalOrdersAmount), 0, ',', '.') }}đ</div>
            <div class="text-xs text-gray-500 mt-1">Tổng giá trị đơn hàng</div>
        </div>

        {{-- Nạp ví --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full uppercase">Deposits</span>
            </div>
            <div class="text-xl font-bold text-gray-800">{{ number_format(round($totalWalletDeposits), 0, ',', '.') }}đ</div>
            <div class="text-xs text-gray-500 mt-1">Nạp ví</div>
        </div>

        {{-- Doanh thu khuyến mãi --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                    </svg>
                </div>
                <span class="text-[10px] font-semibold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full uppercase">Promotions</span>
            </div>
            <div class="text-xl font-bold text-amber-600">{{ number_format(round($totalPromotionRevenue), 0, ',', '.') }}đ</div>
            <div class="text-xs text-gray-500 mt-1">Doanh thu khuyến mãi</div>
        </div>
    </div>

    {{-- ==================== PHÍ NỀN TẢNG ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <h2 class="text-sm font-bold text-gray-800">Phí nền tảng (5% mỗi đơn)</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-gray-100">
            <div class="p-5">
                <div class="text-xs text-gray-500 mb-1 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Đã thu (đơn hoàn thành)
                </div>
                <div class="text-xl font-bold text-emerald-600">{{ number_format(round($totalCommission), 0, ',', '.') }}đ</div>
            </div>

            <div class="p-5">
                <div class="text-xs text-gray-500 mb-1 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                    Tổng phí all-time
                </div>
                <div class="text-xl font-bold text-gray-800">{{ number_format(round($totalCommissionAllTime), 0, ',', '.') }}đ</div>
            </div>

            <div class="p-5">
                <div class="text-xs text-gray-500 mb-1 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    Phí tháng {{ now()->format('m/Y') }}
                </div>
                <div class="text-xl font-bold text-blue-600">{{ number_format(round($thisMonthCommission), 0, ',', '.') }}đ</div>
            </div>

            <div class="p-5">
                <div class="text-xs text-gray-500 mb-1 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                    Số đơn có phí
                </div>
                <div class="text-xl font-bold text-gray-800">{{ number_format($totalCommissionOrders) }}</div>
            </div>
        </div>
    </div>

    {{-- ==================== CHART PHÍ NỀN TẢNG 6 THÁNG ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-5 flex-wrap gap-2">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800">Phí nền tảng 6 tháng gần đây</h2>
            </div>
            <span class="text-xs text-gray-500">
                Tổng: <strong class="text-gray-700">{{ number_format(round($monthlyCommissions->sum('total')), 0, ',', '.') }}đ</strong>
            </span>
        </div>

        @php $chartHeight = 160; @endphp
        <div class="flex items-end justify-between gap-3">
            @foreach($monthlyCommissions as $month)
            @php
            $barHeight = $maxMonthly > 0
            ? max(round(($month['total'] / $maxMonthly) * $chartHeight), 6)
            : 6;
            @endphp
            <div class="flex-1 flex flex-col items-center gap-2 group">
                <div class="w-full relative flex items-end" style="height: {{ $chartHeight }}px;">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] px-2 py-1 rounded whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                        {{ number_format(round($month['total']), 0, ',', '.') }}đ
                    </div>
                    <div class="w-full rounded-t-lg transition-all duration-500
                                {{ $month['total'] > 0 ? 'bg-gradient-to-t from-orange-500 to-orange-400 group-hover:from-orange-600 group-hover:to-orange-500' : 'bg-gray-100' }}"
                        style="height: {{ $barHeight }}px;"></div>
                </div>
                <div class="text-[10px] text-gray-400 font-medium">{{ $month['short'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ==================== CHART DOANH THU + ĐƠN HÀNG 6 THÁNG ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Chart doanh thu --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-5 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-gray-800">Doanh thu 6 tháng</h2>
                </div>
                <span class="text-xs text-gray-500">
                    Tổng: <strong class="text-emerald-600">{{ number_format(round($monthlyRevenue->sum('total')), 0, ',', '.') }}đ</strong>
                </span>
            </div>

            @php $chartHeight = 160; @endphp
            <div class="flex items-end justify-between gap-3">
                @foreach($monthlyRevenue as $month)
                @php
                $barHeight = $maxRevenue > 0
                ? max(round(($month['total'] / $maxRevenue) * $chartHeight), 6)
                : 6;
                @endphp
                <div class="flex-1 flex flex-col items-center gap-2 group">
                    <div class="w-full relative flex items-end" style="height: {{ $chartHeight }}px;">
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] px-2 py-1 rounded whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                            {{ number_format(round($month['total']), 0, ',', '.') }}đ
                        </div>
                        <div class="w-full rounded-t-lg transition-all duration-500
                                    {{ $month['total'] > 0 ? 'bg-gradient-to-t from-emerald-500 to-emerald-400 group-hover:from-emerald-600 group-hover:to-emerald-500' : 'bg-gray-100' }}"
                            style="height: {{ $barHeight }}px;"></div>
                    </div>
                    <div class="text-[10px] text-gray-400 font-medium">{{ $month['short'] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Chart đơn hàng --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-5 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-gray-800">Đơn hàng 6 tháng</h2>
                </div>
                <span class="text-xs text-gray-500">
                    Tổng: <strong class="text-blue-600">{{ number_format($monthlyOrders->sum('total')) }} đơn</strong>
                </span>
            </div>

            @php $chartHeight = 160; @endphp
            <div class="flex items-end justify-between gap-3">
                @foreach($monthlyOrders as $month)
                @php
                $barHeight = $maxOrders > 0
                ? max(round(($month['total'] / $maxOrders) * $chartHeight), 6)
                : 6;
                @endphp
                <div class="flex-1 flex flex-col items-center gap-2 group">
                    <div class="w-full relative flex items-end" style="height: {{ $chartHeight }}px;">
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] px-2 py-1 rounded whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                            {{ number_format($month['total']) }} đơn
                        </div>
                        <div class="w-full rounded-t-lg transition-all duration-500
                                    {{ $month['total'] > 0 ? 'bg-gradient-to-t from-blue-500 to-blue-400 group-hover:from-blue-600 group-hover:to-blue-500' : 'bg-gray-100' }}"
                            style="height: {{ $barHeight }}px;"></div>
                    </div>
                    <div class="text-[10px] text-gray-400 font-medium">{{ $month['short'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ==================== TOP SELLERS THEO DOANH THU ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <h2 class="text-sm font-bold text-gray-800">Top 5 người bán theo doanh thu</h2>
        </div>

        @php
        $maxRevenueSeller = max($topRevenueSellers->max('total_revenue') ?? 1, 1);
        @endphp

        <div class="p-5 space-y-4">
            @forelse($topRevenueSellers as $i => $seller)
            @php $percent = ($seller->total_revenue / $maxRevenueSeller) * 100; @endphp
            <div>
                <div class="flex items-center justify-between gap-3 mb-1.5">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0
                                        {{ $i === 0 ? 'bg-amber-100 text-amber-700' : ($i === 1 ? 'bg-gray-200 text-gray-700' : ($i === 2 ? 'bg-orange-100 text-orange-700' : 'bg-gray-50 text-gray-500')) }}">
                            {{ $i + 1 }}
                        </span>
                        <span class="text-sm font-medium text-gray-800 truncate">
                            {{ $seller->seller->username ?? 'Người bán' }}
                        </span>
                        <span class="text-xs text-gray-400 shrink-0">({{ $seller->total_orders }} đơn)</span>
                    </div>
                    <span class="text-sm font-bold text-emerald-600 shrink-0">
                        {{ number_format(round($seller->total_revenue), 0, ',', '.') }}đ
                    </span>
                </div>
                <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500
                                    {{ $i === 0 ? 'bg-gradient-to-r from-amber-400 to-amber-500' : ($i === 1 ? 'bg-gradient-to-r from-gray-400 to-gray-500' : ($i === 2 ? 'bg-gradient-to-r from-orange-400 to-orange-500' : 'bg-gradient-to-r from-emerald-400 to-emerald-500')) }}"
                        style="width: {{ $percent }}%;"></div>
                </div>
            </div>
            @empty
            <div class="py-8 text-center text-sm text-gray-500">Chưa có dữ liệu</div>
            @endforelse
        </div>
    </div>

    {{-- ==================== 2 CỘT: TOP SELLERS PHÍ + PHÍ GẦN ĐÂY ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Top sellers theo phí --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800">Top người bán đóng góp phí</h2>
            </div>

            <div class="divide-y divide-gray-100 max-h-[500px] overflow-y-auto">
                @forelse($topSellers as $i => $seller)
                <div class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition-colors">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0
                                    {{ $i === 0 ? 'bg-amber-100 text-amber-700' : ($i === 1 ? 'bg-gray-200 text-gray-700' : ($i === 2 ? 'bg-orange-100 text-orange-700' : 'bg-gray-50 text-gray-500')) }}">
                        {{ $i + 1 }}
                    </div>
                    <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden">
                        @if($seller->seller && $seller->seller->avatar)
                        <img src="{{ asset('storage/' . $seller->seller->avatar) }}"
                            alt="{{ $seller->seller->username }}"
                            class="w-full h-full object-cover">
                        @else
                        {{ mb_strtoupper(mb_substr($seller->seller->username ?? 'S', 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800 truncate">
                            {{ $seller->seller->username ?? 'Người bán' }}
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ $seller->total_orders }} đơn hàng
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-sm font-bold text-orange-600">
                            {{ number_format(round($seller->total_commission), 0, ',', '.') }}đ
                        </div>
                        <div class="text-[10px] text-gray-400">phí nền tảng</div>
                    </div>
                </div>
                @empty
                <div class="px-5 py-10 text-center text-sm text-gray-500">
                    Chưa có dữ liệu
                </div>
                @endforelse
            </div>
        </div>

        {{-- Phí gần đây --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800">Phí gần đây</h2>
            </div>

            <div class="divide-y divide-gray-100 max-h-[500px] overflow-y-auto">
                @forelse($recentCommissions as $so)
                <div class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition-colors">
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800 truncate">
                            #{{ $so->order->order_code ?? '—' }}-{{ $so->id }}
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            {{ $so->seller->username ?? 'Seller' }}
                            · {{ $so->created_at->diffForHumans(null, true) }}
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-sm font-bold text-emerald-600">
                            +{{ number_format(round($so->commission_fee), 0, ',', '.') }}đ
                        </div>
                        <div class="text-[10px] text-gray-400">
                            {{ number_format(round($so->subtotal), 0, ',', '.') }}đ × 5%
                        </div>
                    </div>
                </div>
                @empty
                <div class="px-5 py-10 text-center text-sm text-gray-500">
                    Chưa có phí nào
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ==================== THANH TOÁN GẦN ĐÂY ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <h2 class="text-sm font-bold text-gray-800">Thanh toán gần đây</h2>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($recentPayments as $payment)
            <div class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50 transition-colors">
                <div class="w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-gray-800 line-clamp-1">
                        {{ $payment->transaction_code ?? 'Giao dịch #' . $payment->id }}
                    </div>
                    <div class="text-xs text-gray-400 mt-0.5">
                        Đơn: {{ $payment->order->order_code ?? '—' }}
                        · {{ $payment->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
                <div class="font-semibold text-sm shrink-0 text-right
                                {{ $payment->status === 'completed' ? 'text-emerald-600' : 'text-gray-500' }}">
                    @if($payment->status === 'completed')+@endif{{ number_format(round($payment->amount), 0, ',', '.') }}đ
                </div>
            </div>
            @empty
            <div class="px-5 py-16 text-center text-gray-500">Không có giao dịch nào.</div>
            @endforelse
        </div>
    </div>

    {{-- ==================== GIAO DỊCH VÍ ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <h2 class="text-sm font-bold text-gray-800">Giao dịch ví</h2>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($walletTransactions as $transaction)
            @php
            $isCredit = $transaction->amount > 0;
            $typeConfig = [
            'deposit' => ['icon' => 'arrow-down', 'color' => 'emerald'],
            'withdrawal' => ['icon' => 'arrow-up', 'color' => 'red'],
            'payment' => ['icon' => 'credit-card', 'color' => 'blue'],
            'refund' => ['icon' => 'refresh', 'color' => 'amber'],
            'commission' => ['icon' => 'percent', 'color' => 'purple'],
            'bonus' => ['icon' => 'gift', 'color' => 'pink'],
            ];
            $cfg = $typeConfig[$transaction->type] ?? ['icon' => 'circle', 'color' => 'gray'];
            @endphp

            <div class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50 transition-colors">
                <div class="w-9 h-9 rounded-lg bg-{{ $cfg['color'] }}-50 flex items-center justify-center shrink-0">
                    @if($cfg['icon'] === 'arrow-down')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                    @elseif($cfg['icon'] === 'arrow-up')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                    </svg>
                    @elseif($cfg['icon'] === 'credit-card')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    @elseif($cfg['icon'] === 'refresh')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    @elseif($cfg['icon'] === 'percent')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                    </svg>
                    @elseif($cfg['icon'] === 'gift')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                    </svg>
                    @else
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm text-gray-800 line-clamp-1">
                        {{ $transaction->description ?? ucfirst($transaction->type) }}
                    </div>
                    <div class="text-xs text-gray-400 mt-0.5">
                        {{ $transaction->wallet->user->username ?? '—' }}
                        · {{ $transaction->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
                <div class="font-semibold text-sm shrink-0 text-right
                                {{ $isCredit ? 'text-emerald-600' : 'text-red-600' }}">
                    {{ $isCredit ? '+' : '' }}{{ number_format(round($transaction->amount), 0, ',', '.') }}đ
                </div>
            </div>
            @empty
            <div class="px-5 py-16 text-center text-gray-500">Không có giao dịch nào.</div>
            @endforelse
        </div>
    </div>

</div>
@endsection