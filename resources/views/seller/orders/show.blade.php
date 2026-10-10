@extends('layouts.app')
@section('title', 'Chi tiết đơn hàng - Kênh người bán')

@section('content')
@php
$order = $sellerOrder->order;
$buyer = $order->buyer ?? null;

$statusLabels = [
'pending' => 'Chờ xác nhận',
'confirmed' => 'Đã xác nhận',
'preparing' => 'Đang chuẩn bị',
'shipping' => 'Đang giao',
'completed' => 'Hoàn thành',
'cancelled' => 'Đã hủy',
'refunded' => 'Đã hoàn tiền',
];
$statusColors = [
'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
'confirmed' => 'bg-blue-50 text-blue-700 border-blue-200',
'preparing' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
'shipping' => 'bg-purple-50 text-purple-700 border-purple-200',
'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
'cancelled' => 'bg-red-50 text-red-600 border-red-200',
'refunded' => 'bg-gray-50 text-gray-600 border-gray-200',
];

$displayCode = $order->order_code . '-' . $sellerOrder->id;
@endphp

<div class="flex flex-col lg:flex-row gap-6">
    @include('seller.partials.sidebar')

    <div class="flex-1 min-w-0 space-y-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('seller.orders.index') }}" class="hover:text-orange-600 transition-colors">Đơn hàng</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-gray-800 font-medium">#{{ $displayCode }}</span>
        </div>

        {{-- Header --}}
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Chi tiết đơn hàng</h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Mã đơn: <strong class="text-gray-700">{{ $displayCode }}</strong>
                </p>
            </div>
            <span class="text-xs font-semibold px-3 py-1.5 rounded-full border
                         {{ $statusColors[$sellerOrder->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                {{ $statusLabels[$sellerOrder->status] ?? $sellerOrder->status }}
            </span>
        </div>

        {{-- ==================== TIMELINE ==================== --}}
        @php
        $history = \App\Models\OrderStatusHistory::where('order_id', $order->id)
        ->whereIn('new_status', ['confirmed', 'preparing', 'shipping', 'completed', 'cancelled', 'refunded'])
        ->orderBy('created_at')
        ->get();
        @endphp

        @if($history->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Lịch sử trạng thái</h2>
            </div>

            <div class="p-5">
                <div class="relative">
                    {{-- Line dọc --}}
                    <div class="absolute left-3 top-2 bottom-2 w-0.5 bg-gray-200"></div>

                    <div class="space-y-4">
                        @foreach($history as $h)
                        @php
                        $noteColors = [
                        'confirmed' => 'bg-blue-500',
                        'preparing' => 'bg-indigo-500',
                        'shipping' => 'bg-purple-500',
                        'completed' => 'bg-emerald-500',
                        'cancelled' => 'bg-red-500',
                        'refunded' => 'bg-gray-500',
                        ];
                        $noteLabels = [
                        'confirmed' => 'Đã xác nhận',
                        'preparing' => 'Đang chuẩn bị',
                        'shipping' => 'Đang giao',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy',
                        'refunded' => 'Đã hoàn tiền',
                        ];
                        @endphp

                        <div class="relative flex items-start gap-3">
                            {{-- Dot --}}
                            <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 relative z-10 {{ $noteColors[$h->new_status] ?? 'bg-gray-500' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            {{-- Content --}}
                            <div class="flex-1 min-w-0 pt-0.5">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-sm font-semibold text-gray-800">
                                        {{ $noteLabels[$h->new_status] ?? $h->new_status }}
                                    </span>
                                    <span class="text-xs text-gray-400">
                                        {{ $h->created_at->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                                @if($h->note)
                                <div class="text-xs text-gray-500 mt-0.5">{{ $h->note }}</div>
                                @endif
                                <div class="text-[10px] text-gray-400 mt-1 flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    {{ $h->changed_by ? (\App\Models\User::find($h->changed_by)?->username ?? 'Hệ thống') : 'Hệ thống' }}
                                </div>
                            </div>
                        </div>
                        @endforeach

                        {{-- Event tạo đơn --}}
                        <div class="relative flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 relative z-10 bg-orange-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0 pt-0.5">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-sm font-semibold text-gray-800">Đơn hàng được tạo</span>
                                    <span class="text-xs text-gray-400">
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">Đơn hàng đã được đặt</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- BUYER INFO --}}
        @if($buyer)
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Người mua</h2>
            </div>
            <div class="p-5 flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center font-bold text-orange-600 shrink-0 overflow-hidden">
                    @if($buyer->avatar)
                    <img src="{{ asset('storage/' . $buyer->avatar) }}"
                        alt="{{ $buyer->username }}"
                        class="w-full h-full object-cover">
                    @else
                    {{ mb_strtoupper(mb_substr($buyer->username ?? 'K', 0, 1)) }}
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-gray-800 truncate">{{ $buyer->username ?? 'Khách' }}</div>
                    <div class="text-xs text-gray-500 truncate">{{ $buyer->email ?? '' }}</div>
                </div>

                {{-- ✅ NÚT CHAT --}}
                <a href="{{ route('seller.messages.start', $buyer->id) }}"
                    class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors shrink-0 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    Chat
                </a>
            </div>
        </div>
        @endif

        {{-- SHIPPING ADDRESS --}}
        @if($order->shippingAddress)
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Địa chỉ giao hàng</h2>
            </div>
            <div class="p-5">
                <div class="font-semibold text-sm text-gray-800 mb-1">
                    {{ $order->shippingAddress->receiver_name }}
                    <span class="text-gray-400 font-normal mx-1">|</span>
                    {{ $order->shippingAddress->phone }}
                </div>
                <div class="text-sm text-gray-600 leading-relaxed">
                    {{ $order->shippingAddress->address_detail }},
                    {{ $order->shippingAddress->ward }},
                    {{ $order->shippingAddress->district }},
                    {{ $order->shippingAddress->province }}
                </div>
            </div>
        </div>
        @endif

        {{-- PRODUCTS --}}
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Sản phẩm</h2>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach($sellerOrder->items as $item)
                <div class="flex items-center gap-4 p-4">
                    <a href="{{ $item->product ? route('products.show', $item->product->id) : '#' }}"
                        class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 shrink-0">
                        @if($item->product && $item->product->images->first())
                        <img src="{{ asset('storage/' . $item->product->images->first()->path) }}"
                            alt="{{ $item->product_title }}"
                            class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        @endif
                    </a>

                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800 line-clamp-2">{{ $item->product_title }}</div>
                        @if($item->variant_name)
                        <div class="inline-block text-xs text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded mt-1">
                            {{ $item->variant_name }}
                        </div>
                        @endif
                        <div class="flex items-center gap-2 text-xs text-gray-400 mt-1">
                            <span>{{ number_format(round($item->unit_price), 0, ',', '.') }}đ</span>
                            <span>×</span>
                            <span class="font-medium text-gray-600">{{ $item->quantity }}</span>
                        </div>
                    </div>

                    {{-- ✅ SỬA: Hiển thị SUBTOTAL (tổng dòng) --}}
                    <div class="text-right shrink-0">
                        <div class="text-red-600 font-bold text-sm">
                            {{ number_format(round($item->subtotal), 0, ',', '.') }}đ
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Footer tổng đơn --}}
            <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/50 flex items-center justify-between">
                <span class="text-sm text-gray-600">Tổng hàng</span>
                <span class="font-bold text-gray-800">{{ number_format(round($sellerOrder->subtotal), 0, ',', '.') }}đ</span>
            </div>
        </div>

        {{-- ✅ TỔNG KẾT — Rõ phí nền tảng --}}
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Tổng kết</h2>
            </div>

            <div class="p-5 space-y-3">
                {{-- Tạm tính --}}
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Tạm tính (tổng hàng)</span>
                    <span class="font-medium text-gray-800">
                        {{ number_format(round($sellerOrder->subtotal), 0, ',', '.') }}đ
                    </span>
                </div>

                {{-- Phí vận chuyển --}}
                @if($sellerOrder->shipping_fee > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Phí vận chuyển</span>
                    <span class="font-medium text-gray-800">
                        +{{ number_format(round($sellerOrder->shipping_fee), 0, ',', '.') }}đ
                    </span>
                </div>
                @endif

                {{-- ✅ Phí nền tảng (5%) --}}
                @if($sellerOrder->commission_fee > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 flex items-center gap-1.5">
                        Phí nền tảng
                        <span class="text-[10px] text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">5%</span>
                    </span>
                    <span class="font-medium text-orange-600">
                        -{{ number_format(round($sellerOrder->commission_fee), 0, ',', '.') }}đ
                    </span>
                </div>
                @endif

                {{-- Thực nhận --}}
                <div class="pt-3 border-t-2 border-dashed border-gray-200 flex justify-between items-center">
                    <span class="text-sm font-semibold text-gray-700">Thực nhận</span>
                    <span class="text-xl font-bold text-red-600">
                        {{ number_format(round($sellerOrder->total_amount), 0, ',', '.') }}đ
                    </span>
                </div>

                {{-- Info box --}}
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <div class="flex items-start gap-2 text-xs text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Số tiền <strong class="text-gray-700">Thực nhận</strong> đã trừ phí nền tảng 5%. Số tiền này sẽ được cộng vào ví thanh toán sau khi đơn hoàn thành.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ORDER INFO --}}
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Thông tin đơn hàng</h2>
            </div>
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                <div>
                    <div class="text-xs text-gray-500 mb-1">Mã đơn</div>
                    <div class="text-sm font-mono font-bold text-gray-800">{{ $displayCode }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500 mb-1">Ngày đặt</div>
                    <div class="text-sm font-medium text-gray-800">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500 mb-1">Phương thức thanh toán</div>
                    <div class="text-sm font-medium text-gray-800">
                        @if($order->payment_method === 'cod') Thanh toán khi nhận hàng
                        @elseif($order->payment_method === 'wallet') Ví AptechShop
                        @elseif($order->payment_method === 'bank_transfer') Chuyển khoản
                        @else {{ $order->payment_method }} @endif
                    </div>
                </div>
                <div>
                    <div class="text-xs text-gray-500 mb-1">Trạng thái thanh toán</div>
                    @if($order->payment_status === 'paid')
                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-1 rounded">
                        Đã thanh toán
                    </span>
                    @elseif($order->payment_status === 'unpaid')
                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-1 rounded">
                        Chưa thanh toán
                    </span>
                    @else
                    <span class="text-xs font-semibold text-gray-600">{{ $order->payment_status }}</span>
                    @endif
                </div>
                @if($order->buyer_note)
                <div class="sm:col-span-2">
                    <div class="text-xs text-gray-500 mb-1">Ghi chú của người mua</div>
                    <div class="text-sm text-gray-700 bg-gray-50 border border-gray-100 rounded-lg p-3">{{ $order->buyer_note }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-800 mb-3">Cập nhật trạng thái</h3>

            <div class="flex flex-wrap gap-2">
                @if($sellerOrder->status === 'pending')
                <form action="{{ route('seller.orders.status', $sellerOrder) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Xác nhận đơn hàng
                    </button>
                </form>
                @endif

                @if($sellerOrder->status === 'confirmed')
                <form action="{{ route('seller.orders.status', $sellerOrder) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="preparing">
                    <button type="submit" class="inline-flex items-center gap-2 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Chuẩn bị hàng
                    </button>
                </form>
                @endif

                @if($sellerOrder->status === 'preparing')
                <form action="{{ route('seller.orders.status', $sellerOrder) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="shipping">
                    <button type="submit" class="inline-flex items-center gap-2 bg-purple-500 hover:bg-purple-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                        </svg>
                        Giao hàng
                    </button>
                </form>
                @endif

                @if(in_array($sellerOrder->status, ['shipping', 'completed', 'cancelled', 'refunded']))
                <div class="text-sm text-gray-500 italic">
                    Không có hành động nào khả dụng ở trạng thái này.
                </div>
                @endif

                <a href="{{ route('seller.orders.index') }}"
                    class="ml-auto inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Quay lại
                </a>
            </div>
        </div>

    </div>
</div>
@endsection