@extends('layouts.app')

@section('title', 'Thanh toán VIP')

@section('content')

<div class="max-w-5xl mx-auto py-6">

    {{-- Nút quay lại --}}
    <a href="{{ route('vip.index') }}"
       class="inline-flex items-center gap-2 text-gray-600
              hover:text-orange-500 mb-6">
        ← Quay lại
    </a>


    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">


        {{-- ========================= --}}
        {{-- FORM THANH TOÁN --}}
        {{-- ========================= --}}
        <div>

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Thanh toán gói VIP
            </h1>

            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">

                <form action="{{ route('vip.payment') }}" method="POST">

                    @csrf

                    {{-- Gói đang chọn --}}
                    <input type="hidden"
                           name="package"
                           value="{{ strtolower($package['name']) }}">


                    {{-- ========================= --}}
                    {{-- SỐ THẺ --}}
                    {{-- ========================= --}}
                    <div class="mb-5">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Số thẻ
                        </label>

                        <input
                            type="text"
                            name="card_number"
                            placeholder="1234 5678 9012 3456"
                            maxlength="19"
                            class="w-full border border-gray-200 rounded-xl
                                   px-4 py-3 outline-none
                                   focus:border-orange-400 focus:ring-2
                                   focus:ring-orange-100"
                            value="{{ old('card_number') }}"
                        >

                        @error('card_number')
                            <div class="text-red-500 text-xs mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- ========================= --}}
                    {{-- NGÀY HẾT HẠN + CVV --}}
                    {{-- ========================= --}}
                    <div class="grid grid-cols-2 gap-4 mb-6">

                        {{-- Ngày hết hạn --}}
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Ngày hết hạn
                            </label>

                            <input
                                type="text"
                                name="expiry"
                                placeholder="MM/YY"
                                maxlength="5"
                                class="w-full border border-gray-200 rounded-xl
                                       px-4 py-3 outline-none
                                       focus:border-orange-400 focus:ring-2
                                       focus:ring-orange-100"
                                value="{{ old('expiry') }}"
                            >

                            @error('expiry')
                                <div class="text-red-500 text-xs mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- CVV --}}
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Mã bảo mật
                            </label>

                            <input
                                type="text"
                                name="cvv"
                                placeholder="123"
                                maxlength="3"
                                class="w-full border border-gray-200 rounded-xl
                                       px-4 py-3 outline-none
                                       focus:border-orange-400 focus:ring-2
                                       focus:ring-orange-100"
                                value="{{ old('cvv') }}"
                            >

                            @error('cvv')
                                <div class="text-red-500 text-xs mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- ========================= --}}
                    {{-- THÔNG BÁO THANH TOÁN DEMO --}}
                    {{-- ========================= --}}
                    <div class="bg-blue-50 border border-blue-100
                                rounded-xl p-4 mb-5">

                        <div class="text-sm text-blue-700">
                            💳 Đây là hệ thống thanh toán demo.
                        </div>

                        <div class="text-xs text-blue-500 mt-1">
                            Không có tiền thật được trừ từ thẻ.
                        </div>

                    </div>


                    {{-- ========================= --}}
                    {{-- NÚT THANH TOÁN --}}
                    {{-- ========================= --}}
                    <button
                        type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600
                               text-white font-bold py-3
                               rounded-full transition">

                        Thanh toán

                    </button>

                </form>

            </div>

        </div>


        {{-- ========================= --}}
        {{-- THÔNG TIN GÓI VIP --}}
        {{-- ========================= --}}
        <div>

            <div class="bg-white rounded-2xl border
                        border-gray-100 p-6 shadow-sm
                        sticky top-6">

                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Gói VIP {{ $package['name'] }}
                </h2>


                {{-- ========================= --}}
                {{-- QUYỀN LỢI --}}
                {{-- ========================= --}}
                <div class="space-y-3 mb-6">

                    <div class="flex items-center gap-3 text-sm text-gray-700">
                        <span class="text-green-500">✓</span>
                        Kích hoạt tài khoản VIP
                    </div>

                    <div class="flex items-center gap-3 text-sm text-gray-700">
                        <span class="text-green-500">✓</span>
                        Sử dụng toàn bộ đặc quyền VIP
                    </div>

                    <div class="flex items-center gap-3 text-sm text-gray-700">
                        <span class="text-green-500">✓</span>
                        Hỗ trợ khách hàng ưu tiên
                    </div>

                </div>


                <hr class="border-gray-100 mb-5">


{{-- ========================= --}}
{{-- CHI TIẾT THANH TOÁN --}}
{{-- ========================= --}}

<div class="space-y-4">

    {{-- Giá gói --}}
    <div class="flex justify-between items-center">
        <span class="text-gray-600">
            @if($package['trial'])
                Gói tháng
            @else
                Gói {{ $package['name'] }}
            @endif
        </span>

        <span class="font-semibold text-gray-800">
            {{ number_format($package['original_price']) }}đ
        </span>
    </div>


    {{-- Khuyến mãi --}}
    @if($package['trial'])

        <div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600">
                    Khuyến mãi
                </span>

                <span class="font-semibold text-blue-600">
                    -{{ number_format($package['discount']) }}đ
                </span>
            </div>

            <div class="text-sm text-gray-500 mt-1">
                100% off for a month
            </div>
        </div>

    @else

        <div class="flex justify-between items-center">
            <span class="text-gray-600">
                Khuyến mãi
            </span>

            <span class="font-semibold text-gray-800">
                0đ
            </span>
        </div>

    @endif


    {{-- Thuế --}}
    <div class="flex justify-between items-center">
        <span class="text-gray-600">
            Thuế dự kiến
        </span>

        <span class="font-semibold text-gray-800">
            0đ
        </span>
    </div>


    <hr class="border-gray-200 my-5">


    {{-- Thanh toán hôm nay --}}
    <div class="flex justify-between items-center">
        <span class="text-lg font-bold text-gray-900">
            Cần thanh toán hôm nay
        </span>

        <span class="text-xl font-extrabold
            {{ $package['trial']
                ? 'text-gray-900'
                : 'text-gray-900' }}">

            {{ number_format($package['final_price']) }}đ

        </span>
    </div>


    {{-- Thời hạn --}}
    <div class="text-sm text-gray-500 mt-2">
        Thời hạn sử dụng:
        <span class="font-semibold text-gray-700">
            {{ $package['days'] }} ngày
        </span>
    </div>

</div>


{{-- Ghi chú --}}
<div class="text-xs text-gray-400 mt-5">
    Thanh toán demo — không mất tiền thật.
</div>

        </div>

    </div>

</div>

@endsection