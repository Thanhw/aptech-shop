@extends('layouts.admin')
@section('title', 'Dòng tiền')

@section('admin-content')
    @php
        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI DỮ LIỆU THẬT ====
        $stats = [
            'total_revenue'    => 186500000,
            'commission_fee'   => 92300000,
            'vip_revenue'      => 47800000,
            'pending_payout'   => 12400000,
        ];
        $transactions = [
            ['type' => 'commission', 'label' => 'Phí nền tảng - Đơn #1042', 'amount' => 775000, 'date' => '24/08/2026'],
            ['type' => 'vip', 'label' => 'Nâng cấp gói VIP - Nguyễn Văn Thanh', 'amount' => 199000, 'date' => '24/08/2026'],
            ['type' => 'commission', 'label' => 'Phí nền tảng - Đơn #1041', 'amount' => 825000, 'date' => '23/08/2026'],
            ['type' => 'payout', 'label' => 'Chi trả người bán - Trần Thị Hoa', 'amount' => -5000000, 'date' => '22/08/2026'],
            ['type' => 'vip', 'label' => 'Nâng cấp gói VIP - Lê Văn Bình', 'amount' => 349000, 'date' => '21/08/2026'],
        ];
        $typeIcon = ['commission' => '💳', 'vip' => '⭐', 'payout' => '🏦'];
    @endphp

    <h1 class="text-xl font-bold text-gray-800 mb-5">Dòng tiền</h1>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl p-4 text-white">
            <div class="text-xs text-white/80 mb-1">Tổng doanh thu</div>
            <div class="text-lg font-bold">{{ number_format($stats['total_revenue']) }}đ</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Phí hoa hồng đơn hàng</div>
            <div class="text-lg font-bold text-gray-800">{{ number_format($stats['commission_fee']) }}đ</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Doanh thu gói VIP</div>
            <div class="text-lg font-bold text-gray-800">{{ number_format($stats['vip_revenue']) }}đ</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Chờ chi trả seller</div>
            <div class="text-lg font-bold text-amber-600">{{ number_format($stats['pending_payout']) }}đ</div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Giao dịch gần đây</div>
        <div class="divide-y divide-gray-50">
            @foreach($transactions as $t)
                <div class="flex items-center gap-4 px-5 py-3.5">
                    <span class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center text-base shrink-0">{{ $typeIcon[$t['type']] }}</span>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm text-gray-800 line-clamp-1">{{ $t['label'] }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $t['date'] }}</div>
                    </div>
                    <div @class([
                        'font-semibold text-sm shrink-0 w-32 text-right',
                        'text-green-600' => $t['amount'] > 0,
                        'text-gray-500' => $t['amount'] < 0,
                    ])>
                        {{ $t['amount'] > 0 ? '+' : '' }}{{ number_format($t['amount']) }}đ
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection