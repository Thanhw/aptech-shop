@extends('layouts.app')
@section('title', 'Thanh toán')

@section('content')
@php
    $currentUser = Auth::user();
    $addresses = $currentUser->addresses ?? collect();
    $walletBalance = $currentUser->wallet?->balance ?? 0;
    $canUseWallet = $walletBalance >= $totalAmount;
@endphp

<div class="max-w-6xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Thanh toán</h1>
        <p class="text-sm text-gray-500 mt-1">Hoàn tất đơn hàng của bạn</p>
    </div>

    {{-- ==================== STEPPER ==================== --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
        <div class="flex items-center justify-between max-w-2xl mx-auto">
            @php
                $steps = [
                    ['num' => 1, 'label' => 'Giỏ hàng', 'active' => false, 'done' => true],
                    ['num' => 2, 'label' => 'Thanh toán', 'active' => true, 'done' => false],
                    ['num' => 3, 'label' => 'Hoàn tất', 'active' => false, 'done' => false],
                ];
            @endphp

            @foreach($steps as $i => $step)
                <div class="flex items-center {{ $i < count($steps) - 1 ? 'flex-1' : '' }}">
                    <div class="flex flex-col items-center gap-2 shrink-0">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm
                                    {{ $step['done']
                                        ? 'bg-emerald-500 text-white'
                                        : ($step['active']
                                            ? 'bg-orange-500 text-white ring-4 ring-orange-100'
                                            : 'bg-gray-100 text-gray-400') }}">
                            @if($step['done'])
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                {{ $step['num'] }}
                            @endif
                        </div>
                        <span class="text-xs font-medium whitespace-nowrap
                                     {{ $step['active'] ? 'text-orange-600' : ($step['done'] ? 'text-emerald-600' : 'text-gray-400') }}">
                            {{ $step['label'] }}
                        </span>
                    </div>

                    @if($i < count($steps) - 1)
                        <div class="flex-1 h-0.5 mx-3 {{ $step['done'] ? 'bg-emerald-500' : 'bg-gray-200' }}"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @if($cartItems->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-20 text-center">
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-orange-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-orange-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <p class="text-gray-600 font-medium mb-1">Giỏ hàng trống</p>
            <p class="text-sm text-gray-400 mb-5">Bạn chưa có sản phẩm nào để thanh toán</p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors">
                Mua sắm ngay
            </a>
        </div>
    @else
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <div class="flex items-center gap-2 font-semibold mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Có lỗi xảy ra
                </div>
                <ul class="list-disc list-inside text-sm space-y-0.5 pl-6">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
            @csrf
            <input type="hidden" name="coupon_id" id="coupon-id-input" value="">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- ==================== CỘT TRÁI ==================== --}}
                <div class="lg:col-span-2 space-y-5">

                    {{-- ========== ĐỊA CHỈ NHẬN HÀNG ========== --}}
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Địa chỉ nhận hàng</h2>
                            </div>
                            @if($addresses->isNotEmpty())
                                <a href="{{ route('addresses.create') }}" class="text-xs text-orange-600 hover:text-orange-700 font-medium">
                                    + Thêm địa chỉ
                                </a>
                            @endif
                        </div>

                        <div class="p-5">
                            @if($addresses->isEmpty())
                                <div class="text-center py-6">
                                    <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-amber-50 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <p class="text-gray-600 font-medium mb-1">Bạn chưa có địa chỉ giao hàng</p>
                                    <p class="text-sm text-gray-400 mb-4">Vui lòng thêm địa chỉ để tiếp tục</p>
                                    <a href="{{ route('addresses.create') }}"
                                       class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Thêm địa chỉ mới
                                    </a>
                                </div>
                            @else
                                <div class="space-y-3">
                                    @foreach($addresses as $address)
                                        <label class="block cursor-pointer">
                                            <input type="radio"
                                                   name="shipping_address_id"
                                                   value="{{ $address->id }}"
                                                   {{ $address->is_default ? 'checked' : '' }}
                                                   class="peer sr-only"
                                                   required>

                                            <div class="relative flex items-start gap-3 p-4 rounded-xl border-2 border-gray-200 hover:border-orange-300 peer-checked:border-orange-500 peer-checked:bg-orange-50/50 transition-all">
                                                <div class="flex-1 min-w-0 pr-6">
                                                    <div class="flex items-center gap-2 flex-wrap mb-1">
                                                        <span class="font-semibold text-sm text-gray-800">{{ $address->receiver_name }}</span>
                                                        <span class="text-gray-300">|</span>
                                                        <span class="text-sm text-gray-600">{{ $address->phone }}</span>
                                                        @if($address->is_default)
                                                            <span class="text-[10px] font-semibold text-orange-700 bg-orange-100 border border-orange-200 px-2 py-0.5 rounded-full uppercase">
                                                                Mặc định
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="text-sm text-gray-500 leading-relaxed">
                                                        {{ $address->address_detail }}, {{ $address->ward }}, {{ $address->district }}, {{ $address->province }}
                                                    </div>
                                                </div>

                                                {{-- Icon check --}}
                                                <div class="absolute top-3 right-3 w-5 h-5 rounded-full bg-orange-500 flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- ========== SẢN PHẨM ========== --}}
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Sản phẩm ({{ $cartItems->count() }})</h2>
                            </div>
                            <a href="{{ route('cart.index') }}" class="text-xs text-orange-600 hover:text-orange-700 font-medium">
                                Sửa giỏ hàng
                            </a>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @foreach($cartItems as $item)
                                @php
                                    $product = $item->product;
                                    $variant = $item->variant;
                                    $price = $variant?->price ?? $product?->price ?? 0;
                                    $lineTotal = $price * $item->quantity;
                                @endphp
                                @if($product)
                                    <div class="flex items-center gap-4 p-4">
                                        <a href="{{ route('products.show', $product->id) }}"
                                           class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 shrink-0 group">
                                            @if($product->images->first())
                                                <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                                     alt="{{ $product->title }}"
                                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </a>

                                        <div class="flex-1 min-w-0">
                                            <a href="{{ route('products.show', $product->id) }}"
                                               class="text-sm font-medium text-gray-800 hover:text-orange-600 transition-colors line-clamp-2">
                                                {{ $product->title }}
                                            </a>
                                            @if($variant)
                                                <div class="inline-block text-xs text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded mt-1">
                                                    {{ $variant->name }}
                                                </div>
                                            @endif
                                            <div class="flex items-center gap-2 text-xs text-gray-400 mt-1">
                                                <span>{{ number_format($price, 0, ',', '.') }}đ</span>
                                                <span>×</span>
                                                <span class="font-medium text-gray-600">{{ $item->quantity }}</span>
                                            </div>
                                        </div>

                                        <div class="text-red-600 font-bold text-sm shrink-0 text-right">
                                            {{ number_format($lineTotal, 0, ',', '.') }}đ
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    {{-- ========== GHI CHÚ ========== --}}
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Ghi chú cho người bán</h2>
                        </div>
                        <div class="p-5">
                            <textarea name="buyer_note" rows="3"
                                      placeholder="Ví dụ: Giao hàng vào buổi chiều, gọi trước khi giao..."
                                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 resize-none">{{ old('buyer_note') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- ==================== CỘT PHẢI ==================== --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm lg:sticky lg:top-24 overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Đơn hàng của bạn</h2>
                        </div>

                        <div class="p-5 space-y-4">
                            {{-- Mã giảm giá --}}
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1.5">Mã giảm giá</label>
                                <div class="flex gap-2">
                                    <input type="text" id="coupon-input" placeholder="Nhập mã..." autocomplete="off"
                                           class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-500 uppercase tracking-wide">
                                    <button type="button" id="coupon-btn" onclick="applyCoupon()"
                                            class="bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 rounded-lg transition-colors whitespace-nowrap">
                                        Áp dụng
                                    </button>
                                </div>
                                <p id="coupon-message" class="text-xs mt-1.5 hidden"></p>
                            </div>

                            {{-- Summary --}}
                            <div class="space-y-2.5 pt-4 border-t border-gray-100">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Tạm tính ({{ $cartItems->sum('quantity') }} món)</span>
                                    <span class="font-medium text-gray-800">{{ number_format($totalAmount, 0, ',', '.') }}đ</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Phí vận chuyển</span>
                                    <span class="text-emerald-600 font-medium">Miễn phí</span>
                                </div>
                                <div id="discount-row" class="hidden justify-between text-sm">
                                    <span class="text-gray-500">Giảm giá</span>
                                    <span class="text-emerald-600 font-medium" id="discount-amount">-0đ</span>
                                </div>
                                <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                                    <span class="text-sm font-semibold text-gray-700">Tổng cộng</span>
                                    <span class="text-xl font-bold text-red-600" id="final-total">
                                        {{ number_format($totalAmount, 0, ',', '.') }}đ
                                    </span>
                                </div>
                            </div>

                            {{-- Phương thức thanh toán --}}
                            <div class="pt-4 border-t border-gray-100">
                                <label class="block text-xs font-medium text-gray-600 mb-2">Phương thức thanh toán</label>
                                <div class="space-y-2">
                                    {{-- COD --}}
                                    <label class="block cursor-pointer">
                                        <input type="radio" name="payment_method" value="cod" checked class="peer sr-only">
                                        <div class="relative flex items-center gap-3 p-3 rounded-xl border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50/50 transition-all">
                                            <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-semibold text-gray-800">Thanh toán khi nhận hàng</div>
                                                <div class="text-xs text-gray-500">Trả tiền mặt khi nhận hàng</div>
                                            </div>
                                            <div class="absolute top-3 right-3 w-5 h-5 rounded-full bg-orange-500 flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </div>
                                    </label>

                                    {{-- Wallet --}}
                                    <label class="block cursor-pointer {{ !$canUseWallet ? 'opacity-60' : '' }}">
                                        <input type="radio" name="payment_method" value="wallet" class="peer sr-only" {{ !$canUseWallet ? 'disabled' : '' }}>
                                        <div class="relative flex items-center gap-3 p-3 rounded-xl border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50/50 transition-all">
                                            <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-semibold text-gray-800">Ví AptechShop</div>
                                                <div class="text-xs text-gray-500">
                                                    Số dư: <span class="font-medium {{ $canUseWallet ? 'text-emerald-600' : 'text-red-600' }}">{{ number_format($walletBalance, 0, ',', '.') }}đ</span>
                                                    @if(!$canUseWallet)
                                                        <span class="text-red-500">· Không đủ</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="absolute top-3 right-3 w-5 h-5 rounded-full bg-orange-500 flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </div>
                                    </label>

                                    {{-- Bank transfer --}}
                                    <label class="block cursor-pointer">
                                        <input type="radio" name="payment_method" value="bank_transfer" class="peer sr-only">
                                        <div class="relative flex items-center gap-3 p-3 rounded-xl border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50/50 transition-all">
                                            <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-semibold text-gray-800">Chuyển khoản ngân hàng</div>
                                                <div class="text-xs text-gray-500">Chuyển khoản trước khi giao</div>
                                            </div>
                                            <div class="absolute top-3 right-3 w-5 h-5 rounded-full bg-orange-500 flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- Submit --}}
                            <button type="submit" id="submit-btn"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm py-3.5 rounded-xl transition-colors shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Xác nhận đặt hàng
                            </button>

                            <p class="text-[11px] text-gray-400 text-center leading-relaxed">
                                Bằng cách đặt hàng, bạn đồng ý với
                                <a href="#" class="text-orange-600 hover:underline">Điều khoản</a> và
                                <a href="#" class="text-orange-600 hover:underline">Chính sách</a> của AptechShop
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>

<script>
const TOTAL_AMOUNT = {{ (int) $totalAmount }};

async function applyCoupon() {
    const input = document.getElementById('coupon-input');
    const btn = document.getElementById('coupon-btn');
    const msg = document.getElementById('coupon-message');
    const code = input.value.trim().toUpperCase();
    const couponId = document.getElementById('coupon-id-input');

    msg.classList.add('hidden');

    if (!code) {
        showCouponMsg('Vui lòng nhập mã giảm giá', 'error');
        return;
    }

    const originalBtnText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>`;

    try {
        const response = await fetch('{{ route('coupons.check') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ code: code, amount: TOTAL_AMOUNT }),
        });

        const data = await response.json();

        if (data.success) {
            couponId.value = data.coupon_id;
            showCouponMsg('✓ ' + data.message, 'success');
            applyDiscount(data.discount);
        } else {
            couponId.value = '';
            resetDiscount();
            showCouponMsg('✗ ' + (data.message || 'Mã giảm giá không hợp lệ'), 'error');
        }
    } catch (err) {
        console.error(err);
        couponId.value = '';
        resetDiscount();
        showCouponMsg('✗ Không thể kết nối máy chủ, vui lòng thử lại', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalBtnText;
    }
}

function showCouponMsg(text, type) {
    const msg = document.getElementById('coupon-message');
    msg.textContent = text;
    msg.className = 'text-xs mt-1.5 ' + (type === 'success' ? 'text-emerald-600 font-medium' : 'text-red-500');
    msg.classList.remove('hidden');
}

function applyDiscount(discount) {
    const row = document.getElementById('discount-row');
    const discountLabel = document.getElementById('discount-amount');
    const finalTotal = document.getElementById('final-total');

    row.classList.remove('hidden');
    row.classList.add('flex');

    discountLabel.textContent = '-' + formatVND(discount);
    finalTotal.textContent = formatVND(Math.max(0, TOTAL_AMOUNT - discount));
}

function resetDiscount() {
    const row = document.getElementById('discount-row');
    const finalTotal = document.getElementById('final-total');

    row.classList.add('hidden');
    row.classList.remove('flex');
    finalTotal.textContent = formatVND(TOTAL_AMOUNT);
}

function formatVND(amount) {
    return new Intl.NumberFormat('vi-VN').format(amount) + 'đ';
}

document.getElementById('coupon-input')?.addEventListener('input', function () {
    if (this.value.trim() === '') {
        document.getElementById('coupon-id-input').value = '';
        resetDiscount();
        document.getElementById('coupon-message').classList.add('hidden');
    }
});

document.getElementById('checkout-form')?.addEventListener('submit', function () {
    const btn = document.getElementById('submit-btn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = `
            <span class="flex items-center justify-center gap-2">
                <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                Đang xử lý đơn hàng...
            </span>
        `;
    }
});
</script>
@endsection