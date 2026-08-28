@extends('layouts.app')
@section('title', 'Tổng quan - Kênh người bán')

@section('content')
    @php
        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI SỐ LIỆU THẬT ====
        $stats = [
            'revenue' => 48500000,
            'orders'  => 23,
            'active'  => 12,
            'views'   => 1840,
        ];
        $weekly = [
            ['label' => 'T2', 'value' => 40],
            ['label' => 'T3', 'value' => 65],
            ['label' => 'T4', 'value' => 35],
            ['label' => 'T5', 'value' => 80],
            ['label' => 'T6', 'value' => 55],
            ['label' => 'T7', 'value' => 95],
            ['label' => 'CN', 'value' => 60],
        ];
        $barColors = ['bg-orange-500', 'bg-amber-500', 'bg-red-400', 'bg-yellow-500', 'bg-rose-400', 'bg-orange-400', 'bg-amber-400'];
        $topProducts = [
            ['name' => 'iPhone 13 Pro Max 256GB cũ đẹp', 'sold' => 8, 'revenue' => 124000000],
            ['name' => 'MacBook Air M1 2020 8GB/256GB', 'sold' => 5, 'revenue' => 82500000],
            ['name' => 'Samsung Galaxy S22 Ultra', 'sold' => 4, 'revenue' => 44800000],
            ['name' => 'Laptop Dell XPS 13 i7', 'sold' => 3, 'revenue' => 56700000],
        ];
        $maxWeekly = max(array_column($weekly, 'value'));
    @endphp

    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0 space-y-6">
            <h1 class="text-xl font-bold text-gray-800">Tổng quan</h1>

            {{-- Thẻ thống kê --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Doanh thu (tháng)</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($stats['revenue']) }}đ</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Đơn đã bán</div>
                    <div class="text-xl font-bold text-gray-800">{{ $stats['orders'] }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Sản phẩm đang bán</div>
                    <div class="text-xl font-bold text-gray-800">{{ $stats['active'] }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Tổng lượt xem</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($stats['views']) }}</div>
                </div>
            </div>

            {{-- Biểu đồ cột doanh thu tuần --}}
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <div class="text-sm font-semibold text-gray-700 mb-5">Doanh thu 7 ngày gần nhất</div>
                <div class="flex items-end gap-4 h-48">
                    @foreach($weekly as $i => $day)
                        <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                            <span class="text-[11px] text-gray-500 font-medium">{{ number_format($day['value']) }}%</span>
                            <div class="w-full max-w-10 rounded-t-md {{ $barColors[$i % count($barColors)] }} transition-all"
                                 style="height: {{ ($day['value'] / $maxWeekly) * 100 }}%"></div>
                            <span class="text-xs text-gray-400">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Sản phẩm bán chạy --}}
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Sản phẩm bán chạy</div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-400 text-xs">
                            <th class="px-5 py-2 font-medium">Sản phẩm</th>
                            <th class="px-5 py-2 font-medium">Đã bán</th>
                            <th class="px-5 py-2 font-medium">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $p)
                            <tr class="border-t border-gray-50">
                                <td class="px-5 py-3 text-gray-800">{{ $p['name'] }}</td>
                                <td class="px-5 py-3 text-gray-600">{{ $p['sold'] }}</td>
                                <td class="px-5 py-3 text-red-600 font-semibold">{{ number_format($p['revenue']) }}đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection