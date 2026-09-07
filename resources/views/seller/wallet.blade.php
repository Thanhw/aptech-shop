@extends('layouts.app')

@section('title', 'Ví thanh toán - Kênh người bán')

@section('content')

<div class="flex flex-col lg:flex-row gap-6">

    {{-- SIDEBAR --}}
    @include('seller.partials.sidebar')


    {{-- CONTENT --}}
    <div class="flex-1 min-w-0 space-y-6">

        <h1 class="text-xl font-bold text-gray-800">
            Ví thanh toán
        </h1>


        {{-- THÔNG BÁO CHỈ HIỆN TRONG PHẦN VÍ --}}
        @if(session('wallet_success'))
            <div class="bg-green-50 border border-green-200 text-green-700
                        px-5 py-4 rounded-xl text-sm">
                {{ session('wallet_success') }}
            </div>
        @endif

        @if(session('wallet_error'))
            <div class="bg-red-50 border border-red-200 text-red-700
                        px-5 py-4 rounded-xl text-sm">
                {{ session('wallet_error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700
                        px-5 py-4 rounded-xl text-sm">

                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>
        @endif


        {{-- SỐ DƯ --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            {{-- AVAILABLE --}}
            <div class="bg-gradient-to-br from-orange-500 to-amber-500
                        rounded-xl p-5 text-white">

                <div class="text-xs text-white/80 mb-1">
                    Số dư khả dụng
                </div>

                <div class="text-2xl font-bold">
                    {{ number_format($wallet['available']) }}đ
                </div>

            </div>


            {{-- PENDING --}}
            <div class="bg-white rounded-xl border border-gray-100 p-5">

                <div class="text-xs text-gray-400 mb-1">
                    Đang chờ xử lý
                </div>

                <div class="text-2xl font-bold text-amber-600">
                    {{ number_format($wallet['pending']) }}đ
                </div>

            </div>


            {{-- WITHDRAWN --}}
            <div class="bg-white rounded-xl border border-gray-100 p-5">

                <div class="text-xs text-gray-400 mb-1">
                    Đã rút (tổng)
                </div>

                <div class="text-2xl font-bold text-gray-700">
                    {{ number_format($wallet['withdrawn']) }}đ
                </div>

            </div>

        </div>


        {{-- KHU VỰC GIAO DỊCH --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5">

            <div class="flex flex-col sm:flex-row sm:items-center
                        justify-between gap-4">

                <div>

                    <div class="text-sm font-semibold text-gray-800">
                        Giao dịch ví
                    </div>
                </div>


                {{-- 2 NÚT --}}
                <div class="flex gap-3">

                    {{-- NẠP --}}
                    <button
                        type="button"
                        onclick="openWalletModal('deposit')"
                        class="bg-orange-500 hover:bg-orange-600
                               text-white font-semibold text-sm
                               px-6 py-3 rounded-xl transition">

                        + Nạp tiền

                    </button>


                    {{-- RÚT --}}
                    <button
                        type="button"
                        onclick="openWalletModal('withdraw')"
                        class="bg-orange-100 hover:bg-orange-200
                               text-orange-600 font-semibold text-sm
                               px-6 py-3 rounded-xl transition">

                        ↓ Rút tiền

                    </button>

                </div>

            </div>


            {{-- TÀI KHOẢN --}}
            <div class="mt-5 pt-4 border-t border-gray-100">

                <div class="text-sm font-semibold text-gray-700">
                    Tài khoản nhận tiền
                </div>

                <div class="text-sm text-gray-500 mt-1">
                    🏦 Vietcombank •••• 4821 — NGUYEN VAN A
                </div>

            </div>

        </div>


        {{-- LỊCH SỬ --}}
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">

            <div class="px-5 py-4 border-b border-gray-100
                        text-sm font-semibold text-gray-700">

                Lịch sử giao dịch

            </div>


            <div class="divide-y divide-gray-50">

                @forelse($transactions as $t)

                    <div class="flex items-center gap-4 px-5 py-4">

                        {{-- ICON --}}
                        <span class="w-9 h-9 rounded-full bg-gray-50
                                     flex items-center justify-center
                                     text-base shrink-0">

                            @if($t['type'] === 'income')
                                💰
                            @elseif($t['type'] === 'fee')
                                📉
                            @elseif($t['type'] === 'withdraw')
                                🏦
                            @else
                                💵
                            @endif

                        </span>


                        {{-- NỘI DUNG --}}
                        <div class="flex-1 min-w-0">

                            <div class="text-sm text-gray-800 line-clamp-1">
                                {{ $t['label'] }}
                            </div>

                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ $t['date'] }}
                            </div>

                        </div>


                        {{-- TRẠNG THÁI --}}
                        <span
                            class="text-xs font-semibold px-3 py-1
                                   rounded-full shrink-0
                                   {{ $t['status'] === 'completed'
                                        ? 'bg-green-50 text-green-700'
                                        : 'bg-amber-50 text-amber-700' }}">

                            {{ $t['status'] === 'completed'
                                ? 'Hoàn tất'
                                : 'Đang chờ' }}

                        </span>


                        {{-- SỐ TIỀN --}}
                        <div
                            class="font-semibold text-sm shrink-0
                                   w-32 text-right
                                   {{ $t['amount'] > 0
                                        ? 'text-green-600'
                                        : 'text-gray-500' }}">

                            {{ $t['amount'] > 0 ? '+' : '' }}
                            {{ number_format($t['amount']) }}đ

                        </div>

                    </div>

                @empty

                    <div class="px-5 py-10 text-center text-gray-400">
                        Chưa có giao dịch nào.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>



{{-- ========================================================= --}}
{{-- MODAL NẠP / RÚT TIỀN --}}
{{-- ========================================================= --}}

<div
    id="walletModal"
    class="fixed inset-0 z-50 hidden
           items-center justify-center
           bg-black/50 px-4">

    {{-- BOX --}}
    <div
        class="bg-white w-full max-w-md rounded-2xl
               shadow-2xl overflow-hidden">

        {{-- HEADER --}}
        <div class="px-6 py-5 border-b border-gray-100
                    flex items-center justify-between">

            <div>

                <h2
                    id="modalTitle"
                    class="text-lg font-bold text-gray-800">

                    Nạp tiền

                </h2>

                <p
                    id="modalDescription"
                    class="text-sm text-gray-400 mt-1">

                    Nhập số tiền bạn muốn nạp vào ví.

                </p>

            </div>


            {{-- CLOSE --}}
            <button
                type="button"
                onclick="closeWalletModal()"
                class="w-9 h-9 rounded-full
                       bg-gray-100 hover:bg-gray-200
                       text-gray-500 text-xl">

                ×

            </button>

        </div>


        {{-- FORM NẠP --}}
        <form
            id="depositForm"
            method="POST"
            action="{{ route('seller.wallet.deposit') }}"
            class="p-6">

            @csrf

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Số tiền cần nạp
            </label>

            <div class="relative">

                <input
                    type="number"
                    name="amount"
                    min="10000"
                    step="1000"
                    required
                    placeholder="Nhập số tiền"
                    class="w-full border border-gray-200
                           rounded-xl px-4 py-3 pr-14
                           outline-none
                           focus:border-orange-500
                           focus:ring-2 focus:ring-orange-100">

                <span
                    class="absolute right-4 top-1/2
                           -translate-y-1/2
                           text-gray-400 text-sm">

                    đ

                </span>

            </div>

            <p class="text-xs text-gray-400 mt-2">
                Số tiền nạp tối thiểu: <b>10.000đ</b>
            </p>


            <div class="flex justify-end gap-3 mt-6">

                <button
                    type="button"
                    onclick="closeWalletModal()"
                    class="px-5 py-2.5 rounded-xl
                           bg-gray-100 text-gray-600
                           font-semibold">

                    Hủy

                </button>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-xl
                           bg-orange-500 hover:bg-orange-600
                           text-white font-semibold">

                    Xác nhận nạp

                </button>

            </div>

        </form>


        {{-- FORM RÚT --}}
        <form
            id="withdrawForm"
            method="POST"
            action="{{ route('seller.wallet.withdraw') }}"
            class="p-6 hidden">

            @csrf

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Số tiền cần rút
            </label>

            <div class="relative">

                <input
                    type="number"
                    name="amount"
                    min="10000"
                    step="1000"
                    max="{{ $wallet['available'] }}"
                    required
                    placeholder="Nhập số tiền"
                    class="w-full border border-gray-200
                           rounded-xl px-4 py-3 pr-14
                           outline-none
                           focus:border-orange-500
                           focus:ring-2 focus:ring-orange-100">

                <span
                    class="absolute right-4 top-1/2
                           -translate-y-1/2
                           text-gray-400 text-sm">

                    đ

                </span>

            </div>

            <p class="text-xs text-gray-400 mt-2">
                Tối thiểu <b>10.000đ</b>.
                Số dư hiện tại:
                <b>{{ number_format($wallet['available']) }}đ</b>
            </p>


            <div class="flex justify-end gap-3 mt-6">

                <button
                    type="button"
                    onclick="closeWalletModal()"
                    class="px-5 py-2.5 rounded-xl
                           bg-gray-100 text-gray-600
                           font-semibold">

                    Hủy

                </button>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-xl
                           bg-orange-500 hover:bg-orange-600
                           text-white font-semibold">

                    Xác nhận rút

                </button>

            </div>

        </form>

    </div>

</div>



{{-- ========================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ========================================================= --}}

<script>

function openWalletModal(type) {

    const modal = document.getElementById('walletModal');

    const depositForm = document.getElementById('depositForm');
    const withdrawForm = document.getElementById('withdrawForm');

    const title = document.getElementById('modalTitle');
    const description = document.getElementById('modalDescription');


    // Hiện modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');


    if (type === 'deposit') {

        title.innerText = 'Nạp tiền';

        description.innerText =
            'Nhập số tiền bạn muốn nạp vào ví.';

        depositForm.classList.remove('hidden');
        withdrawForm.classList.add('hidden');

    } else {

        title.innerText = 'Rút tiền';

        description.innerText =
            'Nhập số tiền bạn muốn rút về tài khoản ngân hàng.';

        depositForm.classList.add('hidden');
        withdrawForm.classList.remove('hidden');

    }

}


function closeWalletModal() {

    const modal = document.getElementById('walletModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');

}


// Bấm ra ngoài cửa sổ thì đóng
document.getElementById('walletModal').addEventListener(
    'click',
    function(event) {

        if (event.target === this) {
            closeWalletModal();
        }

    }
);


// Nhấn ESC để đóng
document.addEventListener('keydown', function(event) {

    if (event.key === 'Escape') {
        closeWalletModal();
    }

});

</script>

@endsection