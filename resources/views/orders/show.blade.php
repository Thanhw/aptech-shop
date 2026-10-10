@extends('layouts.app')
@section('title', 'Chi tiết đơn hàng')

@section('content')
@php
$order = $sellerOrder->order;
$seller = $sellerOrder->seller;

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

// Timeline
$steps = [
['key' => 'pending', 'label' => 'Đặt hàng', 'icon' => 'cart'],
['key' => 'confirmed', 'label' => 'Xác nhận', 'icon' => 'check'],
['key' => 'preparing', 'label' => 'Chuẩn bị', 'icon' => 'box'],
['key' => 'shipping', 'label' => 'Đang giao', 'icon' => 'truck'],
['key' => 'completed', 'label' => 'Đã giao', 'icon' => 'check-circle'],
];
$statusOrder = ['pending' => 1, 'confirmed' => 2, 'preparing' => 3, 'shipping' => 4, 'completed' => 5];
$currentStep = $statusOrder[$sellerOrder->status] ?? 0;
$isCancelled = in_array($sellerOrder->status, ['cancelled', 'refunded']);

$displayCode = $order->order_code . '-' . $sellerOrder->id;
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('orders.index') }}"
                class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Chi tiết đơn hàng</h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    Mã đơn: <strong class="text-gray-700">{{ $displayCode }}</strong>
                </p>
            </div>
        </div>

        <span class="text-xs font-bold px-3 py-1.5 rounded-full border uppercase tracking-wide
                     {{ $statusColors[$sellerOrder->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
            {{ $statusLabels[$sellerOrder->status] ?? $sellerOrder->status }}
        </span>
    </div>

    {{-- Timeline --}}
    @unless($isCancelled)
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Trạng thái giao hàng
        </h2>

        <div class="relative">
            <div class="absolute top-5 left-0 right-0 h-0.5 bg-gray-200" style="margin-left: 1.25rem; margin-right: 1.25rem;"></div>
            <div class="absolute top-5 left-0 h-0.5 bg-gradient-to-r from-orange-500 to-orange-400 transition-all duration-500"
                style="margin-left: 1.25rem; width: calc({{ $currentStep > 1 ? (($currentStep - 1) / (count($steps) - 1)) * 100 : 0 }}% - 2.5rem);"></div>

            <div class="relative flex items-start justify-between">
                @foreach($steps as $i => $step)
                @php
                $stepNumber = $i + 1;
                $isDone = $stepNumber < $currentStep;
                    $isActive=$stepNumber===$currentStep;
                    $isPending=$stepNumber> $currentStep;
                    @endphp
                    <div class="flex flex-col items-center gap-2 relative z-10 flex-1 min-w-0">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 transition-all
                                        {{ $isDone ? 'bg-orange-500 text-white' : '' }}
                                        {{ $isActive ? 'bg-orange-500 text-white ring-4 ring-orange-100 shadow-lg' : '' }}
                                        {{ $isPending ? 'bg-white border-2 border-gray-200 text-gray-300' : '' }}">
                            @if($isDone)
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            @elseif($step['icon'] === 'cart')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            @elseif($step['icon'] === 'check')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            @elseif($step['icon'] === 'box')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            @elseif($step['icon'] === 'truck')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                            </svg>
                            @elseif($step['icon'] === 'check-circle')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            @endif
                        </div>
                        <div class="text-xs font-semibold text-center
                                        {{ $isDone ? 'text-orange-600' : ($isActive ? 'text-orange-600' : 'text-gray-400') }}">
                            {{ $step['label'] }}
                        </div>
                    </div>
                    @endforeach
            </div>
        </div>

        @if($sellerOrder->shipment && $sellerOrder->status === 'shipping')
        <div class="mt-6 pt-5 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <div class="text-xs text-gray-500 mb-1">Đơn vị vận chuyển</div>
                <div class="text-sm font-semibold text-gray-800">{{ $sellerOrder->shipment->carrier ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-500 mb-1">Mã vận đơn</div>
                <div class="text-sm font-mono font-semibold text-gray-800">{{ $sellerOrder->shipment->tracking_number ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-500 mb-1">Ngày gửi</div>
                <div class="text-sm font-semibold text-gray-800">
                    {{ $sellerOrder->shipment->shipped_at ? $sellerOrder->shipment->shipped_at->format('d/m/Y H:i') : '—' }}
                </div>
            </div>
        </div>
        @endif
    </div>
    @endunless

    {{-- Cancelled banner --}}
    @if($isCancelled)
    <div class="bg-red-50 border border-red-200 rounded-2xl p-5 flex items-start gap-3">
        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>
        <div>
            <div class="text-sm font-bold text-red-800">
                @if($sellerOrder->status === 'cancelled') Đơn hàng đã bị hủy
                @else Đơn hàng đã được hoàn tiền @endif
            </div>
            <div class="text-xs text-red-600 mt-1">Đơn hàng từ shop này không còn hiệu lực.</div>
        </div>
    </div>
    @endif

    {{-- Shop info --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-gray-800">{{ $seller->username ?? 'Người bán' }}</div>
                    @if($seller && $seller->store)
                    <a href="{{ route('stores.show', $seller->store) }}"
                        class="text-xs text-orange-600 hover:text-orange-700 font-medium">
                        Xem shop →
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="divide-y divide-gray-100">
            @foreach($sellerOrder->items as $item)
            <div class="flex items-center gap-4 p-4">
                <a href="{{ $item->product ? route('products.show', $item->product->id) : '#' }}"
                    class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 shrink-0 group">
                    @if($item->product && $item->product->images->first())
                    <img src="{{ asset('storage/' . $item->product->images->first()->path) }}"
                        alt="{{ $item->product_title }}"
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
                    <div class="text-sm font-medium text-gray-800 line-clamp-2">{{ $item->product_title }}</div>
                    @if($item->variant_name)
                    <div class="inline-block text-xs text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded mt-1">
                        {{ $item->variant_name }}
                    </div>
                    @endif
                    <div class="flex items-center gap-2 text-xs text-gray-400 mt-1">
                        <span>{{ number_format($item->unit_price, 0, ',', '.') }}đ</span>
                        <span>×</span>
                        <span class="font-medium text-gray-600">{{ $item->quantity }}</span>
                    </div>
                </div>

                <div class="text-right shrink-0">
                    <div class="text-red-600 font-bold text-sm">
                        {{ number_format($item->unit_price, 0, ',', '.') }}đ
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/50 flex justify-between">
            <span class="text-sm text-gray-500">Tổng đơn shop</span>
            <span class="font-bold text-gray-800">{{ number_format($sellerOrder->total_amount, 0, ',', '.') }}đ</span>
        </div>
    </div>

    {{-- Địa chỉ giao hàng --}}
    @if($order->shippingAddress)
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Địa chỉ nhận hàng</h2>
        </div>
        <div class="p-5">
            <div class="flex items-center gap-2 flex-wrap mb-1">
                <span class="font-semibold text-sm text-gray-800">{{ $order->shippingAddress->receiver_name }}</span>
                <span class="text-gray-300">|</span>
                <span class="text-sm text-gray-600">{{ $order->shippingAddress->phone }}</span>
            </div>
            <div class="text-sm text-gray-500 leading-relaxed">
                {{ $order->shippingAddress->address_detail }},
                {{ $order->shippingAddress->ward }},
                {{ $order->shippingAddress->district }},
                {{ $order->shippingAddress->province }}
            </div>
        </div>
    </div>
    @endif

    {{-- Thông tin đơn --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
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
                <div class="text-xs text-gray-500 mb-1">Ghi chú</div>
                <div class="text-sm text-gray-700 bg-gray-50 border border-gray-100 rounded-lg p-3">{{ $order->buyer_note }}</div>
            </div>
            @endif
        </div>
    </div>

    {{-- Tổng kết --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Tổng kết</h2>
        </div>
        <div class="p-5 space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Tạm tính (đơn shop này)</span>
                <span class="font-medium text-gray-800">{{ number_format($sellerOrder->subtotal, 0, ',', '.') }}đ</span>
            </div>
            @if($sellerOrder->shipping_fee > 0)
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Phí vận chuyển</span>
                <span class="font-medium text-gray-800">{{ number_format($sellerOrder->shipping_fee, 0, ',', '.') }}đ</span>
            </div>
            @endif
            @if($sellerOrder->commission_fee > 0)
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Phí nền tảng</span>
                <span class="font-medium text-gray-800">{{ number_format($sellerOrder->commission_fee, 0, ',', '.') }}đ</span>
            </div>
            @endif
            <div class="pt-3 border-t-2 border-dashed border-gray-200 flex justify-between items-center">
                <span class="text-sm font-semibold text-gray-700">Tổng cộng</span>
                <span class="text-xl font-bold text-red-600">{{ number_format($sellerOrder->total_amount, 0, ',', '.') }}đ</span>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex flex-wrap items-center gap-2">
        @if(in_array($sellerOrder->status, ['pending', 'confirmed']))
        <form action="{{ route('orders.cancel', $sellerOrder->id) }}" method="POST"
            onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này?');">
            @csrf
            @method('PATCH')
            <button type="submit"
                class="inline-flex items-center gap-2 bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Hủy đơn hàng
            </button>
        </form>
        @endif

        @if($sellerOrder->status === 'shipping')
        <form action="{{ route('orders.confirm', $sellerOrder->id) }}" method="POST"
            onsubmit="return confirm('Bạn đã nhận được hàng chưa?');">
            @csrf
            @method('PATCH')
            <button type="submit"
                class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                Đã nhận hàng
            </button>
        </form>
        @endif

        <a href="{{ route('orders.index') }}"
            class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Quay lại danh sách
        </a>
    </div>
</div>
@endsection