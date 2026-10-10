@extends('layouts.admin')
@section('title', 'Chi tiết đơn hàng')

@section('content')
@php
    $statusLabels = [
        'pending'    => 'Chờ xác nhận',
        'confirmed'  => 'Đã xác nhận',
        'processing' => 'Đang xử lý',
        'shipping'   => 'Đang giao',
        'completed'  => 'Hoàn thành',
        'cancelled'  => 'Đã hủy',
        'refunded'   => 'Đã hoàn tiền',
    ];
    $statusColors = [
        'pending'    => 'bg-amber-50 text-amber-700 border-amber-200',
        'confirmed'  => 'bg-blue-50 text-blue-700 border-blue-200',
        'processing' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'shipping'   => 'bg-purple-50 text-purple-700 border-purple-200',
        'completed'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'cancelled'  => 'bg-red-50 text-red-600 border-red-200',
        'refunded'   => 'bg-gray-50 text-gray-600 border-gray-200',
    ];

    $paymentLabels = [
        'paid'     => 'Đã thanh toán',
        'unpaid'   => 'Chưa thanh toán',
        'refunded' => 'Đã hoàn tiền',
        'failed'   => 'Thất bại',
    ];
    $paymentColors = [
        'paid'     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'unpaid'   => 'bg-amber-50 text-amber-700 border-amber-200',
        'refunded' => 'bg-gray-50 text-gray-600 border-gray-200',
        'failed'   => 'bg-red-50 text-red-600 border-red-200',
    ];
@endphp

<div class="space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}"
               class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-xl font-bold text-gray-800">Đơn hàng <span class="font-mono">#{{ $order->order_code }}</span></h1>
                <p class="text-xs text-gray-500 mt-0.5">Chi tiết đơn hàng</p>
            </div>
        </div>

        <span class="inline-flex items-center text-xs font-semibold px-3 py-1.5 rounded-full border {{ $statusColors[$order->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
            {{ $statusLabels[$order->status] ?? $order->status }}
        </span>
    </div>

    {{-- ==================== ORDER INFO ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <h2 class="text-sm font-bold text-gray-800">Thông tin đơn hàng</h2>
        </div>

        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
            <div>
                <div class="text-xs text-gray-500 mb-1">Người mua</div>
                <div class="text-sm font-semibold text-gray-800">{{ $order->buyer->username ?? '—' }}</div>
                <div class="text-xs text-gray-400">{{ $order->buyer->email ?? '' }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-500 mb-1">Ngày đặt hàng</div>
                <div class="text-sm font-medium text-gray-800">{{ $order->created_at->format('d/m/Y H:i') }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-500 mb-1">Tổng tiền</div>
                <div class="text-lg font-bold text-red-600">{{ number_format(round($order->total_amount), 0, ',', '.') }}đ</div>
            </div>

            <div>
                <div class="text-xs text-gray-500 mb-1">Phương thức thanh toán</div>
                <div class="text-sm font-medium text-gray-800 uppercase">{{ $order->payment_method }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-500 mb-1">Trạng thái thanh toán</div>
                <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $paymentColors[$order->payment_status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                    {{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}
                </span>
            </div>

            @if($order->buyer_note)
                <div class="sm:col-span-2">
                    <div class="text-xs text-gray-500 mb-1">Ghi chú của người mua</div>
                    <div class="text-sm text-gray-700 bg-gray-50 border border-gray-100 rounded-lg p-3">{{ $order->buyer_note }}</div>
                </div>
            @endif
        </div>
    </div>

    {{-- ==================== UPDATE STATUS ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </div>
            <h2 class="text-sm font-bold text-gray-800">Cập nhật trạng thái</h2>
        </div>

        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="p-5 flex flex-wrap gap-3 items-end">
            @csrf
            @method('PATCH')

            <div class="flex-1 min-w-[240px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Trạng thái mới</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                    @foreach($statusLabels as $key => $label)
                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Cập nhật
            </button>
        </form>
    </div>

    {{-- ==================== SELLER ORDERS ==================== --}}
    @foreach($order->sellerOrders as $sellerOrder)
        @php
            $soStatusLabels = [
                'pending'    => 'Chờ xác nhận',
                'confirmed'  => 'Đã xác nhận',
                'preparing'  => 'Đang chuẩn bị',
                'shipping'   => 'Đang giao',
                'completed'  => 'Hoàn thành',
                'cancelled'  => 'Đã hủy',
                'refunded'   => 'Đã hoàn tiền',
            ];
            $soStatusColors = [
                'pending'    => 'bg-amber-50 text-amber-700 border-amber-200',
                'confirmed'  => 'bg-blue-50 text-blue-700 border-blue-200',
                'preparing'  => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                'shipping'   => 'bg-purple-50 text-purple-700 border-purple-200',
                'completed'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'cancelled'  => 'bg-red-50 text-red-600 border-red-200',
                'refunded'   => 'bg-gray-50 text-gray-600 border-gray-200',
            ];
        @endphp

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            {{-- Header --}}
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-orange-100 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-gray-800">{{ $sellerOrder->seller->username ?? 'Người bán' }}</div>
                        <div class="text-xs text-gray-400">Mã đơn shop #{{ $sellerOrder->id }}</div>
                    </div>
                </div>

                <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $soStatusColors[$sellerOrder->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                    {{ $soStatusLabels[$sellerOrder->status] ?? $sellerOrder->status }}
                </span>
            </div>

            {{-- Items --}}
            <div class="divide-y divide-gray-100">
                @foreach($sellerOrder->items as $item)
                    <div class="flex items-center gap-4 p-4">
                        <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($item->product && $item->product->images->first())
                                <img src="{{ asset('storage/' . $item->product->images->first()->path) }}"
                                     alt="{{ $item->product_title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-gray-800 line-clamp-2">{{ $item->product_title }}</div>
                            <div class="text-xs text-gray-400 mt-1">
                                {{ number_format(round($item->unit_price), 0, ',', '.') }}đ × {{ $item->quantity }}
                            </div>
                        </div>

                        <div class="text-sm font-bold text-red-600 shrink-0">
                            {{ number_format(round($item->subtotal), 0, ',', '.') }}đ
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Footer --}}
            <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/50 flex items-center justify-between">
                <span class="text-sm text-gray-500">Tổng đơn shop</span>
                <span class="font-bold text-gray-800">{{ number_format(round($sellerOrder->total_amount), 0, ',', '.') }}đ</span>
            </div>
        </div>
    @endforeach

    {{-- ==================== ACTIONS ==================== --}}
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.orders.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Quay lại danh sách
        </a>

        @if($order->status === 'pending')
            <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST"
                  onsubmit="return confirm('Hủy đơn hàng này? Hành động không thể hoàn tác.');">
                @csrf @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Hủy đơn hàng
                </button>
            </form>
        @endif
    </div>

</div>
@endsection