@extends('layouts.app')
@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📦 Đơn hàng của tôi</h1>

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

    @if($orders->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            <p class="text-5xl mb-4">📦</p>
            <p class="mb-4">Bạn chưa có đơn hàng nào.</p>
            <a href="{{ route('products.index') }}" class="text-orange-500 hover:text-orange-600 font-medium">
                Mua sắm ngay
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                    {{-- Header đơn hàng --}}
                    <div class="flex items-center justify-between p-4 border-b border-gray-100 bg-gray-50">
                        <div>
                            <span class="text-sm text-gray-500">Mã đơn: </span>
                            <span class="font-semibold text-gray-800">{{ $order->order_code }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                            <a href="{{ route('orders.show', $order) }}" 
                               class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                Xem chi tiết →
                            </a>
                        </div>
                    </div>

                    {{-- Danh sách sản phẩm --}}
                    <div class="divide-y divide-gray-50">
                        @foreach($order->sellerOrders as $sellerOrder)
                            @foreach($sellerOrder->items as $item)
                                <a href="{{ route('orders.show', $order) }}" class="flex items-center gap-3 p-4 hover:bg-gray-50 transition-colors">
                                    {{-- Hình ảnh --}}
                                    <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                                        @if($item->product && $item->product->images->first())
                                            <img src="{{ asset('storage/' . $item->product->images->first()->path) }}" 
                                                 alt="{{ $item->product_title }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            📦
                                        @endif
                                    </div>
                                    
                                    {{-- Thông tin --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-medium text-gray-800 line-clamp-1">
                                            {{ $item->product_title }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            Người bán: {{ $sellerOrder->seller->username ?? '—' }} · {{ $order->created_at->diffForHumans() }}
                                        </div>
                                        <div class="text-xs text-gray-400">
                                            Số lượng: {{ $item->quantity }}
                                        </div>
                                    </div>
                                    
                                    {{-- Giá --}}
                                    <div class="text-right shrink-0">
                                        <div class="text-red-600 font-bold text-sm">
                                            {{ number_format($item->subtotal, 0, ',', '.') }}đ
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        @endforeach
                    </div>

                    {{-- Footer đơn hàng --}}
                    <div class="flex items-center justify-between p-4 border-t border-gray-100">
                        <div class="text-sm text-gray-500">
                            Tổng tiền: 
                            <span class="font-bold text-red-600 text-base">
                                {{ number_format($order->total_amount, 0, ',', '.') }}đ
                            </span>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            {{-- Trạng thái --}}
                            @php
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
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $statusLabels[$order->status] ?? $order->status }}
                            </span>
                            
                            {{-- Nút hủy đơn --}}
                            @if($order->status === 'pending')
                                <form action="{{ route('orders.cancel', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="text-sm text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-200 hover:border-red-300"
                                            onclick="return confirm('Bạn có chắc muốn hủy đơn hàng?');">
                                        Hủy đơn
                                    </button>
                                </form>
                            @endif
                            
                            {{-- Nút xem chi tiết --}}
                            <a href="{{ route('orders.show', $order) }}" 
                               class="text-sm text-blue-600 hover:text-blue-800 px-3 py-1.5 rounded-lg border border-blue-200 hover:border-blue-300">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection