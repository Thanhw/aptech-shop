@extends('layouts.app')
@section('title', 'Ví thanh toán - Kênh người bán')

@section('content')
    @php
        $currentUser = Auth::user();
        $wallet = $currentUser->wallet;
        $availableBalance = $wallet->balance ?? 0;
        $pendingBalance = $wallet ? \App\Models\WalletTransaction::where('wallet_id', $wallet->id)
            ->where('status', 'pending')
            ->sum('amount') : 0;
        $totalWithdrawn = $wallet ? \App\Models\WalletTransaction::where('wallet_id', $wallet->id)
            ->where('type', 'withdrawal')
            ->where('status', 'completed')
            ->sum('amount') : 0;
        $transactions = $wallet ? \App\Models\WalletTransaction::where('wallet_id', $wallet->id)
            ->latest()
            ->take(20)
            ->get() : collect();
        $defaultBank = $currentUser->bankAccounts()->where('is_default', true)->first();
    @endphp

    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0 space-y-6">
            <h1 class="text-xl font-bold text-gray-800">Ví thanh toán</h1>

            {{-- Số dư --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl p-5 text-white">
                    <div class="text-xs text-white/80 mb-1">Số dư khả dụng</div>
                    <div class="text-2xl font-bold">{{ number_format($availableBalance, 0, ',', '.') }}đ</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <div class="text-xs text-gray-400 mb-1">Đang chờ xử lý</div>
                    <div class="text-2xl font-bold text-amber-600">{{ number_format($pendingBalance, 0, ',', '.') }}đ</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <div class="text-xs text-gray-400 mb-1">Đã rút (tổng)</div>
                    <div class="text-2xl font-bold text-gray-700">{{ number_format(abs($totalWithdrawn), 0, ',', '.') }}đ</div>
                </div>
            </div>

            {{-- Rút tiền + tài khoản liên kết --}}
            <div class="bg-white rounded-xl border border-gray-100 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold text-gray-700 mb-1">Tài khoản nhận tiền</div>
                    @if($defaultBank)
                        <div class="text-sm text-gray-500">
                            🏦 {{ $defaultBank->bank_name }} •••• {{ substr($defaultBank->account_number, -4) }} — {{ $defaultBank->account_holder }}
                        </div>
                    @else
                        <div class="text-sm text-gray-400">Chưa liên kết tài khoản ngân hàng</div>
                        <a href="{{ route('bank-accounts.index') }}" class="text-sm text-orange-500 hover:underline">Liên kết ngay</a>
                    @endif
                </div>
                <a href="{{ route('wallet.withdraw') }}" 
                   class="bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-6 py-2.5 rounded-full w-fit shrink-0">
                    Rút tiền
                </a>
            </div>

            {{-- Lịch sử giao dịch --}}
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Lịch sử giao dịch</div>
                <div class="divide-y divide-gray-50">
                    @forelse($transactions as $transaction)
                        @php
                            // Xác định dấu +/− dựa vào TYPE
                            $isCredit = in_array($transaction->type, ['deposit', 'refund', 'commission', 'receive']);
                            $isDebit = in_array($transaction->type, ['payment', 'withdrawal', 'withdraw', 'purchase', 'send']);
                        @endphp
                        
                        <div class="flex items-center gap-4 px-5 py-3.5">
                            <span class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center text-base shrink-0">
                                @if($transaction->type === 'deposit') 💰
                                @elseif($transaction->type === 'withdrawal' || $transaction->type === 'withdraw') 🏦
                                @elseif($transaction->type === 'payment') 💳
                                @elseif($transaction->type === 'refund') ↩️
                                @else 💰
                                @endif
                            </span>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm text-gray-800 line-clamp-1">
                                    {{ $transaction->description ?? $transaction->type }}
                                </div>
                                <div class="text-xs text-gray-400 mt-0.5">{{ $transaction->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                            @php
                                $statusLabels = [
                                    'pending' => 'Đang chờ',
                                    'completed' => 'Hoàn tất',
                                    'failed' => 'Thất bại',
                                    'cancelled' => 'Đã hủy',
                                ];
                                $statusClasses = [
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'completed' => 'bg-green-50 text-green-700',
                                    'failed' => 'bg-red-50 text-red-600',
                                    'cancelled' => 'bg-gray-100 text-gray-500',
                                ];
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0 {{ $statusClasses[$transaction->status] ?? 'bg-gray-100 text-gray-500' }}">
                                {{ $statusLabels[$transaction->status] ?? $transaction->status }}
                            </span>
                            <div class="font-semibold text-sm shrink-0 w-32 text-right {{ $isCredit ? 'text-green-600' : 'text-red-600' }}">
                                {{ $isCredit ? '+' : '-' }}{{ number_format($transaction->amount, 0, ',', '.') }}đ
                            </div>
                        </div>
                    @empty
                        <div class="py-16 text-center text-gray-500">Chưa có giao dịch nào.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection