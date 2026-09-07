@extends('layouts.admin')
@section('title', 'Dòng tiền')

@section('content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">Dòng tiền</h1>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl p-4 text-white">
            <div class="text-xs text-white/80 mb-1">Tổng doanh thu</div>
            <div class="text-lg font-bold">{{ number_format($totalRevenue) }}đ</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Tổng giá trị đơn hàng</div>
            <div class="text-lg font-bold text-gray-800">{{ number_format($totalOrdersAmount) }}đ</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Nạp ví</div>
            <div class="text-lg font-bold text-gray-800">{{ number_format($totalWalletDeposits) }}đ</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-4">
            <div class="text-xs text-gray-400 mb-1">Doanh thu khuyến mãi</div>
            <div class="text-lg font-bold text-amber-600">{{ number_format($totalPromotionRevenue) }}đ</div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Thanh toán gần đây</div>
        <div class="divide-y divide-gray-50">
            @forelse($recentPayments as $payment)
                <div class="flex items-center gap-4 px-5 py-3.5">
                    <span class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center text-base shrink-0">💳</span>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm text-gray-800 line-clamp-1">
                            {{ $payment->transaction_code ?? 'Giao dịch #' . $payment->id }}
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            Đơn hàng: {{ $payment->order->order_code ?? '—' }} · 
                            {{ $payment->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    <div class="font-semibold text-sm shrink-0 w-32 text-right {{ $payment->status === 'completed' ? 'text-green-600' : 'text-gray-500' }}">
                        @if($payment->status === 'completed')+@endif{{ number_format($payment->amount) }}đ
                    </div>
                </div>
            @empty
                <div class="px-5 py-16 text-center text-gray-500">Không có giao dịch nào.</div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Giao dịch ví</div>
        <div class="divide-y divide-gray-50">
            @forelse($walletTransactions as $transaction)
                <div class="flex items-center gap-4 px-5 py-3.5">
                    <span class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center text-base shrink-0">
                        @if($transaction->type === 'deposit') 💰
                        @elseif($transaction->type === 'withdrawal') 🏦
                        @elseif($transaction->type === 'payment') 💳
                        @elseif($transaction->type === 'refund') ↩️
                        @endif
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm text-gray-800 line-clamp-1">
                            {{ $transaction->description ?? $transaction->type }}
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            User: {{ $transaction->wallet->user->username ?? '—' }} · 
                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    <div class="font-semibold text-sm shrink-0 w-32 text-right {{ $transaction->amount > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $transaction->amount > 0 ? '+' : '' }}{{ number_format($transaction->amount) }}đ
                    </div>
                </div>
            @empty
                <div class="px-5 py-16 text-center text-gray-500">Không có giao dịch nào.</div>
            @endforelse
        </div>
    </div>
@endsection