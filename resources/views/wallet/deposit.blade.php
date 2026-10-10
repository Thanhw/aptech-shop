@extends('layouts.app')
@section('title', 'Nạp tiền vào ví')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('wallet.index') }}" class="hover:text-orange-600 transition-colors">Ví của tôi</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-800 font-medium">Nạp tiền</span>
    </nav>

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Nạp tiền vào ví</h1>
            <p class="text-sm text-gray-500 mt-0.5">Nạp tiền để mua sắm và thanh toán</p>
        </div>
    </div>

    {{-- Số dư hiện tại --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
            <div>
                <div class="text-xs text-gray-500">Số dư hiện tại</div>
                <div class="text-base font-bold text-gray-800">
                    {{ number_format(Auth::user()->wallet->balance ?? 0, 0, ',', '.') }}đ
                </div>
            </div>
        </div>
        <a href="{{ route('wallet.index') }}" class="text-sm text-orange-600 hover:text-orange-700 font-medium">
            Xem ví →
        </a>
    </div>

    {{-- FORM NẠP TIỀN --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('wallet.deposit') }}" method="POST" id="deposit-form">
            @csrf

            {{-- Số tiền --}}
            <div class="mb-6">
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                    Số tiền muốn nạp <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="number" name="amount" id="amount"
                           min="10000" step="10000" required
                           value="{{ old('amount') }}"
                           placeholder="Nhập số tiền"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3.5 pr-14 text-base font-medium focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 @error('amount') border-red-500 @enderror">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-base text-gray-400 font-semibold">đ</span>
                </div>
                <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Số tiền tối thiểu: <strong>10,000đ</strong>
                </p>
                @error('amount')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gợi ý --}}
            <div class="mb-6">
                <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">
                    Hoặc chọn nhanh
                </label>
                <div class="grid grid-cols-3 gap-2">
                    @foreach([50000, 100000, 200000, 500000, 1000000, 2000000] as $amount)
                        <button type="button"
                                onclick="setAmount({{ $amount }})"
                                data-amount="{{ $amount }}"
                                class="amount-btn border border-gray-200 hover:border-orange-400 hover:bg-orange-50 text-sm font-semibold py-2.5 rounded-lg transition-colors text-gray-700">
                            {{ number_format($amount, 0, ',', '.') }}đ
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Preview số dư sau nạp --}}
            <div id="preview-box" class="hidden bg-emerald-50 border border-emerald-100 rounded-xl p-4 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs text-emerald-700 mb-1">Số dư sau khi nạp</div>
                        <div class="text-lg font-bold text-emerald-700" id="preview-balance">
                            {{ number_format(Auth::user()->wallet->balance ?? 0, 0, ',', '.') }}đ
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-emerald-600 mb-1">Số tiền nạp</div>
                        <div class="text-sm font-semibold text-emerald-700" id="preview-amount">
                            +0đ
                        </div>
                    </div>
                </div>
            </div>

            {{-- Thông báo --}}
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-6 flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="text-sm text-blue-800">
                    <div class="font-semibold mb-0.5">Ví demo</div>
                    <div class="text-blue-700 text-xs">
                        Đây là ví thử nghiệm — số dư sẽ được cộng <strong>ngay lập tức</strong> sau khi xác nhận.
                    </div>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 pt-2 border-t border-gray-100">
                <a href="{{ route('wallet.index') }}"
                   class="flex-1 text-center border border-gray-300 text-gray-700 font-semibold text-sm py-3 rounded-xl hover:bg-gray-50 transition-colors">
                    Hủy
                </a>
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm py-3 rounded-xl transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Xác nhận nạp
                </button>
            </div>
        </form>
    </div>

    {{-- Ghi chú --}}
    <div class="bg-gray-50 rounded-xl p-4 text-xs text-gray-500 space-y-1.5">
        <div class="flex items-center gap-1.5 font-medium text-gray-600 mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Lưu ý
        </div>
        <div>• Số tiền nạp tối thiểu là 10,000đ.</div>
        <div>• Số dư sẽ có hiệu lực ngay sau khi nạp thành công.</div>
        <div>• Liên hệ hỗ trợ nếu có vấn đề phát sinh.</div>
    </div>
</div>

<script>
const currentBalance = {{ Auth::user()->wallet->balance ?? 0 }};

function setAmount(amount) {
    document.getElementById('amount').value = amount;
    document.querySelectorAll('.amount-btn').forEach(btn => {
        btn.classList.remove('border-orange-500', 'bg-orange-50', 'text-orange-600');
        btn.classList.add('border-gray-200', 'text-gray-700');
    });
    event.currentTarget.classList.add('border-orange-500', 'bg-orange-50', 'text-orange-600');
    event.currentTarget.classList.remove('border-gray-200', 'text-gray-700');
    updatePreview();
}

function updatePreview() {
    const amount = parseInt(document.getElementById('amount').value) || 0;
    const preview = document.getElementById('preview-box');

    if (amount >= 10000) {
        preview.classList.remove('hidden');
        document.getElementById('preview-amount').textContent = '+' + amount.toLocaleString('vi-VN') + 'đ';
        document.getElementById('preview-balance').textContent = (currentBalance + amount).toLocaleString('vi-VN') + 'đ';
    } else {
        preview.classList.add('hidden');
    }
}

document.getElementById('amount').addEventListener('input', updatePreview);

// Loading state khi submit
document.getElementById('deposit-form').addEventListener('submit', function() {
    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = `
        <span class="flex items-center justify-center gap-2">
            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            Đang xử lý...
        </span>
    `;
});
</script>
@endsection