@extends('layouts.admin')
@section('title', 'Chi tiết đơn hàng')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.orders.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Chi tiết đơn hàng #{{ $order->order_code }}</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-4">
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <div class="text-sm text-gray-400">Người mua</div>
                <div class="font-semibold">{{ $order->buyer->username ?? '—' }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-400">Ngày đặt</div>
                <div class="font-semibold">{{ $order->created_at->format('d/m/Y H:i') }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-400">Tổng tiền</div>
                <div class="font-bold text-red-600 text-lg">{{ number_format($order->total_amount, 0, ',', '.') }}đ</div>
            </div>
            <div>
                <div class="text-sm text-gray-400">Phương thức</div>
                <div class="font-semibold">{{ strtoupper($order->payment_method) }}</div>
            </div>
        </div>

        {{-- Cập nhật trạng thái --}}
        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex gap-2 items-end">
            @csrf
            @method('PATCH')
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cập nhật trạng thái</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="shipping" {{ $order->status === 'shipping' ? 'selected' : '' }}>Đang giao</option>
                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    <option value="refunded" {{ $order->status === 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
                </select>
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white text-sm px-4 py-2 rounded-lg">
                Cập nhật
            </button>
        </form>
    </div>

    {{-- Seller orders --}}
    @foreach($order->sellerOrders as $sellerOrder)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-4">
            <div class="flex items-center justify-between mb-4">
                <div class="font-semibold">🏪 {{ $sellerOrder->seller->username ?? 'Người bán' }}</div>
                <span class="text-sm text-gray-500">{{ $sellerOrder->status }}</span>
            </div>
            
            @foreach($sellerOrder->items as $item)
                <div class="flex items-center gap-3 py-2 border-t border-gray-100">
                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden">
                        @if($item->product && $item->product->images->first())
                            <img src="{{ asset('storage/' . $item->product->images->first()->path) }}" 
                                 alt="{{ $item->product_title }}"
                                 class="w-full h-full object-cover">
                        @else
                            📦
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-medium">{{ $item->product_title }}</div>
                        <div class="text-xs text-gray-400">x{{ $item->quantity }}</div>
                    </div>
                    <div class="text-sm font-bold">{{ number_format($item->subtotal, 0, ',', '.') }}đ</div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
@endsection