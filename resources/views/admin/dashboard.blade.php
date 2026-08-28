@extends('layouts.admin')
@section('title', 'Tổng quan - Quản trị')

@section('admin-content')
    @php
        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI SỐ LIỆU THẬT ====
        $stats = [
            'total_users'    => 1284,
            'total_sellers'  => 312,
            'total_products' => 2650,
            'pending_review' => 47,
            'total_revenue'  => 186500000,
            'total_orders'   => 356,
        ];
        $weekly = [
            ['label' => 'T2', 'value' => 45], ['label' => 'T3', 'value' => 60], ['label' => 'T4', 'value' => 38],
            ['label' => 'T5', 'value' => 72], ['label' => 'T6', 'value' => 50], ['label' => 'T7', 'value' => 90], ['label' => 'CN', 'value' => 65],
        ];
        $barColors = ['bg-orange-500', 'bg-amber-500', 'bg-red-400', 'bg-yellow-500', 'bg-rose-400', 'bg-orange-400', 'bg-amber-400'];
        $maxWeekly = max(array_column($weekly, 'value'));
        $topCategories = [
            ['name' => 'Điện thoại & Phụ kiện', 'sold' => 412, 'revenue' => 58200000],
            ['name' => 'Máy tính & Laptop', 'sold' => 198, 'revenue' => 71400000],
            ['name' => 'Thời trang Nam', 'sold' => 356, 'revenue' => 12800000],
            ['name' => 'Thời trang Nữ', 'sold' => 289, 'revenue' => 9600000],
        ];
    @endphp

    <h1 class="text-xl font-bold text-gray-800 mb-5">Tổng quan hệ thống</h1>

    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Tổng người dùng</div>
            <div class="text-xl font-bold text-gray-800">{{ number_format($stats['total_users']) }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Người bán</div>
            <div class="text-xl font-bold text-gray-800">{{ number_format($stats['total_sellers']) }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Tổng sản phẩm</div>
            <div class="text-xl font-bold text-gray-800">{{ number_format($stats['total_products']) }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Chờ duyệt</div>
            <div class="text-xl font-bold text-amber-600">{{ $stats['pending_review'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Doanh thu phí nền tảng</div>
            <div class="text-xl font-bold text-gray-800">{{ number_format($stats['total_revenue']) }}đ</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Tổng đơn hàng</div>
            <div class="text-xl font-bold text-gray-800">{{ number_format($stats['total_orders']) }}</div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 p-5 mb-6">
        <div class="text-sm font-semibold text-gray-700 mb-5">Đơn hàng 7 ngày gần nhất</div>
        <div class="flex items-end gap-4 h-48">
            @foreach($weekly as $i => $day)
                <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                    <span class="text-[11px] text-gray-500 font-medium">{{ $day['value'] }}</span>
                    <div class="w-full max-w-10 rounded-t-md {{ $barColors[$i % count($barColors)] }}"
                         style="height: {{ ($day['value'] / $maxWeekly) * 100 }}%"></div>
                    <span class="text-xs text-gray-400">{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Danh mục bán chạy</div>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 text-xs">
                    <th class="px-5 py-2 font-medium">Danh mục</th>
                    <th class="px-5 py-2 font-medium">Đã bán</th>
                    <th class="px-5 py-2 font-medium">Doanh thu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topCategories as $c)
                    <tr class="border-t border-gray-50">
                        <td class="px-5 py-3 text-gray-800">{{ $c['name'] }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $c['sold'] }}</td>
                        <td class="px-5 py-3 text-red-600 font-semibold">{{ number_format($c['revenue']) }}đ</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection