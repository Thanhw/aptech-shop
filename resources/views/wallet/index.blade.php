@extends('layouts.app')
@section('title', 'Ví của tôi')

@section('content')
    @php
        $currentUser = Auth::user();
        $wallet = $currentUser->wallet;
        $transactions = $wallet ? $wallet->transactions()->latest()->paginate(20) : collect();
    @endphp

    <div class="max-w-3xl mx-auto">
        <h1 class="text-xl font-bold text-gray-800 mb-5">💰 Ví của tôi</h1>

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

        <div class="bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl p-6 text-white mb-6">
            <div class="text-sm text-white/80 mb-2">Số dư hiện tại</div>
            <div class="text-3xl font-bold">{{ number_format($wallet->balance ?? 0, 0, ',', '.') }}đ</div>
        </div>

        <div class="flex gap-3 mb-6">
            <button type="button" onclick="document.getElementById('deposit-modal').classList.remove('hidden')" 
                    class="flex-1 bg-orange-500 hover:bg-orange-600 text-white text-center py-2 rounded-lg font-semibold transition-colors">
                💰 Nạp tiền
            </button>
            <button type="button" onclick="document.getElementById('withdraw-modal').classList.remove('hidden')"
                    class="flex-1 bg-white border border-orange-500 text-orange-500 text-center py-2 rounded-lg font-semibold hover:bg-orange-50 transition-colors">
                🏦 Rút tiền
            </button>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 font-semibold">Lịch sử giao dịch</div>
            @forelse($transactions as $transaction)
                @php
                    // CHỈ dựa vào type
                    $isDebit = in_array($transaction->type, ['payment', 'withdrawal', 'withdraw', 'purchase', 'send']);
                    $isCredit = in_array($transaction->type, ['deposit', 'refund', 'commission', 'receive']);
                @endphp
                
                <div class="flex items-center gap-3 px-5 py-3 border-b border-gray-50">
                    <span class="text-xl">
                        @if($transaction->type === 'deposit') 💰
                        @elseif($transaction->type === 'withdrawal' || $transaction->type === 'withdraw') 🏦
                        @elseif($transaction->type === 'payment') 💳
                        @elseif($transaction->type === 'refund') ↩️
                        @else 💰
                        @endif
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800 truncate">
                            {{ $transaction->description ?? $transaction->type }}
                        </div>
                        <div class="text-xs text-gray-400">{{ $transaction->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="font-semibold shrink-0 {{ $isCredit ? 'text-green-600' : 'text-red-600' }}">
                        {{ $isCredit ? '+' : '-' }}{{ number_format($transaction->amount, 0, ',', '.') }}đ
                    </div>
                </div>
            @empty
                <div class="py-16 text-center text-gray-500">Chưa có giao dịch nào.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $transactions->links() }}</div>
    </div>
@endsection