@extends('layouts.app')
@section('title', 'Ví thanh toán - Kênh người bán')

@section('content')
    @php
        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI DỮ LIỆU THẬT ====
        $wallet = [
            'available' => 12450000,
            'pending'   => 3200000,
            'withdrawn' => 68000000,
        ];
        $transactions = [
            ['type' => 'income',  'label' => 'Thu tiền bán "iPhone 13 Pro Max 256GB"', 'amount' => 15500000, 'date' => '24/08/2026', 'status' => 'completed'],
            ['type' => 'fee',     'label' => 'Phí nền tảng (5%)',                       'amount' => -775000,  'date' => '24/08/2026', 'status' => 'completed'],
            ['type' => 'withdraw','label' => 'Rút tiền về Vietcombank •••• 4821',       'amount' => -5000000, 'date' => '22/08/2026', 'status' => 'completed'],
            ['type' => 'income',  'label' => 'Thu tiền bán "MacBook Air M1 2020"',       'amount' => 16500000, 'date' => '20/08/2026', 'status' => 'completed'],
            ['type' => 'fee',     'label' => 'Phí nền tảng (5%)',                       'amount' => -825000,  'date' => '20/08/2026', 'status' => 'completed'],
            ['type' => 'income',  'label' => 'Thu tiền bán "Laptop Dell XPS 13 i7"',     'amount' => 18900000, 'date' => '18/08/2026', 'status' => 'pending'],
        ];
        $typeIcon = ['income' => '💰', 'fee' => '📉', 'withdraw' => '🏦'];
        $statusLabel = ['completed' => 'Hoàn tất', 'pending' => 'Đang chờ'];
        $statusClass = ['completed' => 'bg-green-50 text-green-700', 'pending' => 'bg-amber-50 text-amber-700'];
    @endphp

    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0 space-y-6">
            <h1 class="text-xl font-bold text-gray-800">Ví thanh toán</h1>

            {{-- Số dư --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl p-5 text-white">
                    <div class="text-xs text-white/80 mb-1">Số dư khả dụng</div>
                    <div class="text-2xl font-bold">{{ number_format($wallet['available']) }}đ</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <div class="text-xs text-gray-400 mb-1">Đang chờ xử lý</div>
                    <div class="text-2xl font-bold text-amber-600">{{ number_format($wallet['pending']) }}đ</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <div class="text-xs text-gray-400 mb-1">Đã rút (tổng)</div>
                    <div class="text-2xl font-bold text-gray-700">{{ number_format($wallet['withdrawn']) }}đ</div>
                </div>
            </div>

            {{-- Rút tiền + tài khoản liên kết --}}
            <div class="bg-white rounded-xl border border-gray-100 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold text-gray-700 mb-1">Tài khoản nhận tiền</div>
                    <div class="text-sm text-gray-500">🏦 Vietcombank •••• 4821 — NGUYEN VAN A</div>
                </div>
                <button type="button" title="Giao diện demo — chưa xử lý"
                        class="bg-gray-200 text-gray-400 font-semibold text-sm px-6 py-2.5 rounded-full cursor-not-allowed w-fit shrink-0">
                    Rút tiền
                </button>
            </div>

            {{-- Lịch sử giao dịch --}}
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Lịch sử giao dịch</div>
                <div class="divide-y divide-gray-50">
                    @foreach($transactions as $t)
                        <div class="flex items-center gap-4 px-5 py-3.5">
                            <span class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center text-base shrink-0">{{ $typeIcon[$t['type']] }}</span>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm text-gray-800 line-clamp-1">{{ $t['label'] }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">{{ $t['date'] }}</div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0 {{ $statusClass[$t['status']] }}">
                                {{ $statusLabel[$t['status']] }}
                            </span>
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
        </div>
    </div>
@endsection