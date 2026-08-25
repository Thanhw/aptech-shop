@extends('layouts.app')
@section('title', 'Chi tiêu của tôi')

@section('content')
    @php
        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI SỐ LIỆU THẬT ====
        $stats = [
            'spent'   => 27300000,
            'orders'  => 6,
            'pending' => 1,
            'saved'   => 9,
        ];
        $monthly = [
            ['label' => 'T3', 'value' => 30],
            ['label' => 'T4', 'value' => 55],
            ['label' => 'T5', 'value' => 20],
            ['label' => 'T6', 'value' => 70],
            ['label' => 'T7', 'value' => 45],
            ['label' => 'T8', 'value' => 90],
        ];
        $barColors = ['bg-blue-500', 'bg-indigo-500', 'bg-violet-500', 'bg-sky-500', 'bg-cyan-500', 'bg-blue-400'];
        $recentOrders = [
            ['name' => 'iPhone 13 Pro Max 256GB cũ đẹp', 'seller' => 'Nguyễn Văn Thanh', 'amount' => 15500000, 'date' => '24/08/2026', 'status' => 'paid'],
            ['name' => 'MacBook Air M1 2020 8GB/256GB', 'seller' => 'Trần Thị Hoa', 'amount' => 16500000, 'date' => '20/08/2026', 'status' => 'completed'],
            ['name' => 'Giày sneaker nam Adidas', 'seller' => 'Lê Văn Bình', 'amount' => 550000, 'date' => '18/08/2026', 'status' => 'pending'],
        ];
        $statusLabel = ['paid' => 'Đã thanh toán', 'completed' => 'Hoàn tất', 'pending' => 'Chờ xử lý'];
        $statusClass = ['paid' => 'bg-green-50 text-green-700', 'completed' => 'bg-indigo-50 text-indigo-700', 'pending' => 'bg-amber-50 text-amber-700'];
        $maxMonthly = max(array_column($monthly, 'value'));
    @endphp

    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800">Chi tiêu của tôi</h1>
            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-orange-600 hover:underline">Xem tất cả đơn mua →</a>
        </div>

        {{-- Thẻ thống kê --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="text-xs text-gray-400 mb-1">Tổng chi tiêu (tháng)</div>
                <div class="text-xl font-bold text-gray-800">{{ number_format($stats['spent']) }}đ</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="text-xs text-gray-400 mb-1">Đơn đã mua</div>
                <div class="text-xl font-bold text-gray-800">{{ $stats['orders'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="text-xs text-gray-400 mb-1">Đang chờ xử lý</div>
                <div class="text-xl font-bold text-amber-600">{{ $stats['pending'] }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="text-xs text-gray-400 mb-1">Sản phẩm yêu thích</div>
                <div class="text-xl font-bold text-gray-800">{{ $stats['saved'] }}</div>
            </div>
        </div>

        {{-- Biểu đồ chi tiêu theo tháng --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <div class="text-sm font-semibold text-gray-700 mb-5">Chi tiêu 6 tháng gần nhất</div>
            <div class="flex items-end gap-4 h-48">
                @foreach($monthly as $i => $m)
                    <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                        <span class="text-[11px] text-gray-500 font-medium">{{ number_format($m['value']) }}%</span>
                        <div class="w-full max-w-10 rounded-t-md {{ $barColors[$i % count($barColors)] }} transition-all"
                             style="height: {{ ($m['value'] / $maxMonthly) * 100 }}%"></div>
                        <span class="text-xs text-gray-400">{{ $m['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Lịch sử mua gần đây --}}
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Đơn mua gần đây</div>
            <div class="divide-y divide-gray-50">
                @foreach($recentOrders as $o)
                    <div class="flex items-center gap-4 px-5 py-3.5">
                        <div class="flex-1 min-w-0">
                            <div class="text-sm text-gray-800 line-clamp-1">{{ $o['name'] }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">Người bán: {{ $o['seller'] }} · {{ $o['date'] }}</div>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0 {{ $statusClass[$o['status']] }}">
                            {{ $statusLabel[$o['status']] }}
                        </span>
                        <div class="text-red-600 font-semibold text-sm shrink-0 w-32 text-right">
                            {{ number_format($o['amount']) }}đ
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection