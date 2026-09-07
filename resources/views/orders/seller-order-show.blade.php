@extends('layouts.app')
@section('title', 'Chi tiết đơn hàng #' . $sellerOrder->order->order_code)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Chi tiết đơn hàng</h1>
        <a href="{{ route('seller.orders.index') }}" class="text-sm text-orange-500 hover:underline">← Quay lại</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Thông tin đơn hàng --}}
    <div class="bg-white rounded-xl border border-gray-100 p-6 mb-4">
        <div class="flex items-center justify-between mb-4">
            <div>
                <div class="text-sm text-gray-400">Mã đơn hàng</div>
                <div class="font-bold">{{ $sellerOrder->order->order_code }}</div>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-400">Ngày đặt</div>
                <div>{{ $sellerOrder->created_at->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        @php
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
                'pending' => 'bg-amber-100 text-amber-700',
                'confirmed' => 'bg-blue-100 text-blue-700',
                'preparing' => 'bg-indigo-100 text-indigo-700',
                'shipping' => 'bg-purple-100 text-purple-700',
                'completed' => 'bg-green-100 text-green-700',
                'cancelled' => 'bg-red-100 text-red-600',
                'refunded' => 'bg-gray-100 text-gray-600',
            ];
        @endphp

        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$sellerOrder->status] ?? 'bg-gray-100 text-gray-600' }}">
            {{ $statusLabels[$sellerOrder->status] ?? $sellerOrder->status }}
        </span>

        {{-- Người mua --}}
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="text-sm font-semibold text-gray-700 mb-2">👤 Người mua</div>
            <div class="text-sm text-gray-600">{{ $sellerOrder->order->buyer->username ?? '—' }}</div>
            @if($sellerOrder->order->shippingAddress)
                <div class="text-sm text-gray-600 mt-1">
                    📍 {{ $sellerOrder->order->shippingAddress->receiver_name }} - {{ $sellerOrder->order->shippingAddress->phone }}
                </div>
                <div class="text-sm text-gray-600">
                    {{ $sellerOrder->order->shippingAddress->address_detail }}, 
                    {{ $sellerOrder->order->shippingAddress->ward }}, 
                    {{ $sellerOrder->order->shippingAddress->district }}, 
                    {{ $sellerOrder->order->shippingAddress->province }}
                </div>
            @endif
        </div>
    </div>

    {{-- Sản phẩm --}}
    <div class="bg-white rounded-xl border border-gray-100 p-6 mb-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">📦 Sản phẩm</h2>
        
        <div class="space-y-3">
            @foreach($sellerOrder->items as $item)
                <div class="flex items-center gap-3 p-3 border border-gray-100 rounded-lg">
                    <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                        @if($item->product && $item->product->images->first())
                            <img src="{{ asset('storage/' . $item->product->images->first()->path) }}" 
                                 alt="{{ $item->product_title }}"
                                 class="w-full h-full object-cover">
                        @else
                            📦
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800">{{ $item->product_title }}</div>
                        @if($item->variant_name)
                            <div class="text-xs text-gray-400">{{ $item->variant_name }}</div>
                        @endif
                        <div class="text-xs text-gray-500">Số lượng: {{ $item->quantity }}</div>
                    </div>
                    <div class="text-sm font-bold shrink-0">{{ number_format($item->subtotal, 0, ',', '.') }}đ</div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-between mt-4 pt-4 border-t border-gray-100">
            <span class="text-gray-500">Tổng cộng</span>
            <span class="font-bold text-red-600 text-lg">{{ number_format($sellerOrder->total_amount, 0, ',', '.') }}đ</span>
        </div>
    </div>

    {{-- Cập nhật trạng thái --}}
    <div class="bg-white rounded-xl border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">🔄 Cập nhật trạng thái</h2>
        
        <form action="{{ route('seller.orders.status', $sellerOrder) }}" method="POST" class="flex flex-wrap gap-2">
            @csrf
            @method('PATCH')
            
            @if($sellerOrder->status === 'pending')
                <button type="submit" name="status" value="confirmed" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                    ✅ Xác nhận đơn hàng
                </button>
            @endif
            
            @if($sellerOrder->status === 'confirmed')
                <button type="submit" name="status" value="preparing" class="px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600">
                    📦 Chuẩn bị hàng
                </button>
            @endif
            
            @if($sellerOrder->status === 'preparing')
                <button type="submit" name="status" value="shipping" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
                    🚚 Bắt đầu giao hàng
                </button>
            @endif
            
            @if($sellerOrder->status === 'shipping')
                <button type="submit" name="status" value="completed" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                    ✅ Hoàn thành
                </button>
            @endif
            
            @if(in_array($sellerOrder->status, ['pending', 'confirmed']))
                <button type="submit" name="status" value="cancelled" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600"
                        onclick="return confirm('Bạn có chắc muốn hủy đơn hàng?');">
                    ❌ Hủy đơn hàng
                </button>
            @endif
        </form>
    </div>
</div>
@endsection