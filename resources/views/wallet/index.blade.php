@extends('layouts.app')
@section('title', 'Ví của tôi')

@section('content')
@php
    $currentUser = Auth::user();
    $wallet = $currentUser->wallet;

    // Thống kê
    $totalDeposit = $wallet
        ? \App\Models\WalletTransaction::where('wallet_id', $wallet->id)
            ->where('type', 'deposit')
            ->where('status', 'completed')
            ->sum('amount')
        : 0;

    $totalWithdraw = $wallet
        ? \App\Models\WalletTransaction::where('wallet_id', $wallet->id)
            ->whereIn('type', ['withdrawal', 'withdraw'])
            ->where('status', 'completed')
            ->sum('amount')
        : 0;

    $totalSpent = $wallet
        ? \App\Models\WalletTransaction::where('wallet_id', $wallet->id)
            ->where('type', 'payment')
            ->where('status', 'completed')
            ->sum('amount')
        : 0;

    $transactions = $wallet
        ? $wallet->transactions()->latest()->paginate(20)
        : collect();
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Ví của tôi</h1>
        <p class="text-sm text-gray-500 mt-1">Quản lý số dư và lịch sử giao dịch</p>
    </div>


    {{-- ==================== CARD SỐ DƯ CHÍNH ==================== --}}
    <div class="bg-gradient-to-br from-orange-500 via-orange-400 to-amber-500 rounded-2xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
        <div class="pointer-events-none absolute -left-8 -top-8 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none absolute right-4 -bottom-8 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>

        <div class="relative flex items-start justify-between gap-4">
            <div>
                <div class="text-sm text-white/80 mb-2 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    Số dư hiện tại
                </div>
                <div class="text-3xl sm:text-4xl font-bold tracking-tight">
                    {{ number_format($wallet->balance ?? 0, 0, ',', '.') }}đ
                </div>
            </div>

            <div class="w-12 h-12 rounded-full bg-white/20 backdrop-blur flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        @if($wallet && $wallet->status === 'locked')
            <div class="mt-4 inline-flex items-center gap-2 bg-red-500/20 backdrop-blur border border-white/20 px-3 py-1.5 rounded-full text-xs font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Ví đang bị khóa
            </div>
        @endif
    </div>

    {{-- ==================== 3 THẺ THỐNG KÊ ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        {{-- Tổng nạp --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-xs text-gray-500">Tổng nạp</div>
                    <div class="text-base font-bold text-emerald-600 truncate">
                        {{ number_format($totalDeposit, 0, ',', '.') }}đ
                    </div>
                </div>
            </div>
        </div>

        {{-- Tổng chi --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-xs text-gray-500">Tổng chi</div>
                    <div class="text-base font-bold text-red-600 truncate">
                        {{ number_format($totalSpent, 0, ',', '.') }}đ
                    </div>
                </div>
            </div>
        </div>

        {{-- Tổng rút --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-xs text-gray-500">Tổng rút</div>
                    <div class="text-base font-bold text-amber-600 truncate">
                        {{ number_format($totalWithdraw, 0, ',', '.') }}đ
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== 2 NÚT HÀNH ĐỘNG ==================== --}}
    <div class="grid grid-cols-2 gap-3">
        <button type="button" onclick="openDepositModal()"
                class="inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm py-3 rounded-xl transition-colors shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nạp tiền
        </button>

        <button type="button" onclick="openWithdrawModal()"
                class="inline-flex items-center justify-center gap-2 bg-white border border-orange-500 text-orange-600 hover:bg-orange-50 font-semibold text-sm py-3 rounded-xl transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/>
            </svg>
            Rút tiền
        </button>
    </div>

    {{-- ==================== LỊCH SỬ GIAO DỊCH ==================== --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header + Filter --}}
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Lịch sử giao dịch</h2>
                <span class="text-xs text-gray-400">({{ $transactions->total() ?? 0 }})</span>
            </div>
        </div>

        {{-- Transaction list --}}
        @forelse($transactions as $transaction)
            @php
                $isDebit = in_array($transaction->type, ['payment', 'withdrawal', 'withdraw', 'purchase', 'send']);
                $isCredit = in_array($transaction->type, ['deposit', 'refund', 'commission', 'receive', 'bonus', 'adjustment']);

                // Icon + màu theo type
                $typeConfig = [
                    'deposit'    => ['icon' => 'arrow-down',  'color' => 'emerald'],
                    'withdrawal' => ['icon' => 'arrow-up',    'color' => 'red'],
                    'withdraw'   => ['icon' => 'arrow-up',    'color' => 'red'],
                    'payment'    => ['icon' => 'credit-card', 'color' => 'blue'],
                    'refund'     => ['icon' => 'refresh',     'color' => 'amber'],
                    'commission' => ['icon' => 'percent',     'color' => 'purple'],
                    'bonus'      => ['icon' => 'gift',        'color' => 'pink'],
                    'adjustment' => ['icon' => 'settings',    'color' => 'gray'],
                ];
                $cfg = $typeConfig[$transaction->type] ?? ['icon' => 'circle', 'color' => 'gray'];

                $typeLabels = [
                    'deposit'    => 'Nạp tiền',
                    'withdrawal' => 'Rút tiền',
                    'withdraw'   => 'Rút tiền',
                    'payment'    => 'Thanh toán',
                    'refund'     => 'Hoàn tiền',
                    'commission' => 'Hoa hồng',
                    'bonus'      => 'Thưởng',
                    'adjustment' => 'Điều chỉnh',
                ];
                $typeLabel = $typeLabels[$transaction->type] ?? ucfirst($transaction->type);
            @endphp

            <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-50 hover:bg-gray-50 transition-colors">

                {{-- Icon --}}
                <div class="w-10 h-10 rounded-full bg-{{ $cfg['color'] }}-50 flex items-center justify-center shrink-0">
                    @if($cfg['icon'] === 'arrow-down')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                        </svg>
                    @elseif($cfg['icon'] === 'arrow-up')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                        </svg>
                    @elseif($cfg['icon'] === 'credit-card')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    @elseif($cfg['icon'] === 'refresh')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    @elseif($cfg['icon'] === 'percent')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                        </svg>
                    @elseif($cfg['icon'] === 'gift')
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @endif
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-gray-800 truncate">
                        {{ $transaction->description ?: $typeLabel }}
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-400 mt-0.5">
                        <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                        @if($transaction->status && $transaction->status !== 'completed')
                            <span>•</span>
                            <span class="
                                @if($transaction->status === 'pending') text-amber-600
                                @elseif($transaction->status === 'failed') text-red-600
                                @elseif($transaction->status === 'cancelled') text-gray-500
                                @endif
                            ">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Amount --}}
                <div class="text-right shrink-0">
                    <div class="font-bold text-sm {{ $isCredit ? 'text-emerald-600' : 'text-red-600' }}">
                        {{ $isCredit ? '+' : '-' }}{{ number_format($transaction->amount, 0, ',', '.') }}đ
                    </div>
                    @if($transaction->balance_after)
                        <div class="text-[10px] text-gray-400 mt-0.5">
                            Số dư: {{ number_format($transaction->balance_after, 0, ',', '.') }}đ
                        </div>
                    @endif
                </div>
            </div>
        @empty
            {{-- Empty state --}}
            <div class="py-20 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <p class="text-gray-600 font-medium mb-1">Chưa có giao dịch nào</p>
                <p class="text-sm text-gray-400 mb-4">Các giao dịch của bạn sẽ xuất hiện ở đây</p>
                <button type="button" onclick="openDepositModal()"
                        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nạp tiền ngay
                </button>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($transactions instanceof \Illuminate\Pagination\LengthAwarePaginator && $transactions->hasPages())
        <div>{{ $transactions->links() }}</div>
    @endif

</div>

{{-- ==================== MODAL NẠP TIỀN ==================== --}}
<div id="deposit-modal" class="hidden fixed inset-0 z-[10000] flex items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 relative">
        <button type="button" onclick="closeModal('deposit-modal')"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div class="flex items-center gap-3 mb-5">
            <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Nạp tiền vào ví</h3>
                <p class="text-xs text-gray-500">Tối thiểu 10,000đ</p>
            </div>
        </div>

        <form action="{{ route('wallet.deposit') }}" method="POST" id="deposit-form">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Số tiền muốn nạp
                </label>
                <div class="relative">
                    <input type="number" name="amount" id="deposit-amount" min="10000" step="10000" required
                           placeholder="Nhập số tiền"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 pr-12 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-400 font-medium">đ</span>
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">Chọn nhanh</label>
                <div class="grid grid-cols-3 gap-2">
                    @foreach([50000, 100000, 200000, 500000, 1000000, 2000000] as $amount)
                        <button type="button"
                                onclick="document.getElementById('deposit-amount').value = {{ $amount }}"
                                class="border border-gray-200 hover:border-orange-400 hover:bg-orange-50 text-xs font-semibold py-2 rounded-lg transition-colors text-gray-700">
                            {{ number_format($amount / 1000, 0, ',', '.') }}K
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 mb-5 flex items-start gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-xs text-blue-700">
                    Đây là ví demo — số dư sẽ được cộng <strong>ngay lập tức</strong>.
                </div>
            </div>

            <div class="flex gap-2">
                <button type="button" onclick="closeModal('deposit-modal')"
                        class="flex-1 border border-gray-300 text-gray-700 font-semibold text-sm py-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    Hủy
                </button>
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Xác nhận nạp
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ==================== MODAL RÚT TIỀN ==================== --}}
<div id="withdraw-modal" class="hidden fixed inset-0 z-[10000] flex items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 relative">
        <button type="button" onclick="closeModal('withdraw-modal')"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div class="flex items-center gap-3 mb-5">
            <div class="w-12 h-12 rounded-full bg-amber-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Rút tiền</h3>
                <p class="text-xs text-gray-500">Số dư khả dụng: {{ number_format($wallet->balance ?? 0, 0, ',', '.') }}đ</p>
            </div>
        </div>

        <form action="{{ route('wallet.withdraw') }}" method="POST" id="withdraw-form">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Số tiền muốn rút
                </label>
                <div class="relative">
                    <input type="number" name="amount" id="withdraw-amount" min="50000" step="10000" required
                           max="{{ $wallet->balance ?? 0 }}"
                           placeholder="Nhập số tiền"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 pr-12 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-gray-400 font-medium">đ</span>
                </div>
                <p class="text-xs text-gray-400 mt-1">Tối thiểu: 50,000đ</p>
            </div>

            <div class="bg-amber-50 border border-amber-100 rounded-xl p-3 mb-5 flex items-start gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div class="text-xs text-amber-700">
                    Yêu cầu rút tiền sẽ được xử lý trong <strong>1-3 ngày làm việc</strong>.
                </div>
            </div>

            <div class="flex gap-2">
                <button type="button" onclick="closeModal('withdraw-modal')"
                        class="flex-1 border border-gray-300 text-gray-700 font-semibold text-sm py-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    Hủy                </button>
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Yêu cầu rút
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openDepositModal() {
    const modal = document.getElementById('deposit-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => document.getElementById('deposit-amount').focus(), 100);
}

function openWithdrawModal() {
    const modal = document.getElementById('withdraw-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => document.getElementById('withdraw-amount').focus(), 100);
}

function closeModal(id) {
    const modal = document.getElementById(id);
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Đóng modal khi click backdrop
document.querySelectorAll('#deposit-modal, #withdraw-modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });
});

// Đóng modal khi nhấn ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('#deposit-modal, #withdraw-modal').forEach(m => {
            m.classList.add('hidden');
            m.classList.remove('flex');
        });
    }
});
</script>
@endsection