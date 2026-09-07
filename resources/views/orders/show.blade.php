@extends('layouts.app')
@section('title', 'Chi tiết đơn hàng')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-5">
            <h1 class="text-xl font-bold text-gray-800">Chi tiết đơn hàng</h1>
            <a href="{{ route('orders.index') }}" class="text-sm text-orange-500 hover:underline">← Quay lại</a>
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

        <div class="bg-white rounded-xl border border-gray-100 p-6 mb-4">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <div class="text-sm text-gray-400">Mã đơn hàng</div>
                    <div class="font-bold">{{ $order->order_code }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-400">Ngày đặt</div>
                    <div>{{ $order->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
            
            @php
                // Enum đúng cho orders.status
                $statusLabels = [
                    'pending' => 'Chờ xác nhận',
                    'confirmed' => 'Đã xác nhận',
                    'processing' => 'Đang xử lý',
                    'shipping' => 'Đang giao',
                    'completed' => 'Hoàn thành',
                    'cancelled' => 'Đã hủy',
                    'refunded' => 'Đã hoàn tiền',
                ];
                $statusColors = [
                    'pending' => 'bg-amber-100 text-amber-700',
                    'confirmed' => 'bg-blue-100 text-blue-700',
                    'processing' => 'bg-indigo-100 text-indigo-700',
                    'shipping' => 'bg-purple-100 text-purple-700',
                    'completed' => 'bg-green-100 text-green-700',
                    'cancelled' => 'bg-red-100 text-red-600',
                    'refunded' => 'bg-gray-100 text-gray-600',
                ];
                
                // Enum đúng cho seller_orders.status
                $sellerStatusLabels = [
                    'pending' => 'Chờ xác nhận',
                    'confirmed' => 'Đã xác nhận',
                    'preparing' => 'Đang chuẩn bị',
                    'shipping' => 'Đang giao',
                    'completed' => 'Hoàn thành',
                    'cancelled' => 'Đã hủy',
                    'refunded' => 'Đã hoàn tiền',
                ];
            @endphp
            
            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $statusLabels[$order->status] ?? $order->status }}
            </span>
            
            {{-- Thông tin thanh toán --}}
            <div class="mt-4 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Phương thức thanh toán</span>
                    <span>
                        @if($order->payment_method === 'cod')
                            💵 Thanh toán khi nhận hàng
                        @elseif($order->payment_method === 'wallet')
                            💰 Ví AptechShop
                        @elseif($order->payment_method === 'bank_transfer')
                            🏦 Chuyển khoản
                        @else
                            {{ $order->payment_method }}
                        @endif
                    </span>
                </div>
                <div class="flex items-center justify-between text-sm mt-2">
                    <span class="text-gray-500">Trạng thái thanh toán</span>
                    <span>
                        @if($order->payment_status === 'paid')
                            <span class="text-green-600">✅ Đã thanh toán</span>
                        @elseif($order->payment_status === 'unpaid')
                            <span class="text-amber-600">⏳ Chưa thanh toán</span>
                        @elseif($order->payment_status === 'refunded')
                            <span class="text-gray-600">↩️ Đã hoàn tiền</span>
                        @else
                            {{ $order->payment_status }}
                        @endif
                    </span>
                </div>
            </div>
        </div>

        {{-- Địa chỉ nhận hàng --}}
        @if($order->shippingAddress)
            <div class="bg-white rounded-xl border border-gray-100 p-6 mb-4">
                <div class="text-sm font-semibold text-gray-700 mb-2">📍 Địa chỉ nhận hàng</div>
                <div class="text-sm text-gray-600">
                    {{ $order->shippingAddress->receiver_name }} - {{ $order->shippingAddress->phone }}
                </div>
                <div class="text-sm text-gray-600">
                    {{ $order->shippingAddress->address_detail }}, {{ $order->shippingAddress->ward }}, 
                    {{ $order->shippingAddress->district }}, {{ $order->shippingAddress->province }}
                </div>
            </div>
        @endif

        @foreach($order->sellerOrders as $sellerOrder)
            <div class="bg-white rounded-xl border border-gray-100 p-6 mb-4">
                <div class="flex items-center justify-between mb-4">
                    <div class="font-semibold">🏪 Người bán: {{ $sellerOrder->seller->username ?? '—' }}</div>
                    <span class="text-sm text-gray-500">
                        {{ $sellerStatusLabels[$sellerOrder->status] ?? $sellerOrder->status }}
                    </span>
                </div>
                
                @foreach($sellerOrder->items as $item)
                    <div class="flex items-center gap-3 py-3 border-t border-gray-50">
                        <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($item->product && $item->product->images->first())
                                <img src="{{ asset('storage/' . $item->product->images->first()->path) }}" 
                                     class="w-full h-full object-cover">
                            @else
                                📦
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium">{{ $item->product_title }}</div>
                            @if($item->variant_name)
                                <div class="text-xs text-gray-400">{{ $item->variant_name }}</div>
                            @endif
                            <div class="text-xs text-gray-400">x{{ $item->quantity }}</div>
                        </div>
                        <div class="text-sm font-bold shrink-0">{{ number_format($item->subtotal, 0, ',', '.') }}đ</div>
                    </div>
                @endforeach
                
                <div class="flex justify-between mt-3 pt-3 border-t border-gray-100">
                    <span class="text-sm text-gray-500">Tổng đơn người bán</span>
                    <span class="font-bold">{{ number_format($sellerOrder->total_amount, 0, ',', '.') }}đ</span>
                </div>
                
                {{-- Thông tin vận chuyển --}}
                @if($sellerOrder->shipment)
                    <div class="mt-3 pt-3 border-t border-gray-100 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Vận chuyển</span>
                            <span>{{ $sellerOrder->shipment->carrier ?? '—' }}</span>
                        </div>
                        @if($sellerOrder->shipment->tracking_number)
                            <div class="flex justify-between mt-1">
                                <span class="text-gray-500">Mã vận đơn</span>
                                <span>{{ $sellerOrder->shipment->tracking_number }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        @endforeach

        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span>Tạm tính</span>
                    <span>{{ number_format($order->subtotal, 0, ',', '.') }}đ</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Phí vận chuyển</span>
                    <span>{{ number_format($order->shipping_fee, 0, ',', '.') }}đ</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-sm">
                        <span>Giảm giá</span>
                        <span class="text-green-600">-{{ number_format($order->discount_amount, 0, ',', '.') }}đ</span>
                    </div>
                @endif
                <hr>
                <div class="flex justify-between font-bold text-lg">
                    <span>Tổng cộng</span>
                    <span class="text-red-600">{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
                </div>
            </div>
            
            {{-- Nút hành động --}}
            @if($order->status === 'pending')
                <div class="flex gap-3 mt-4 pt-4 border-t border-gray-100">
                    <form action="{{ route('orders.cancel', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50"
                                onclick="return confirm('Bạn có chắc muốn hủy đơn hàng?');">
                            Hủy đơn hàng
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection