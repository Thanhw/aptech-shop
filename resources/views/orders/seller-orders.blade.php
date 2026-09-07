@extends('layouts.app')
@section('title', 'Đơn hàng - Kênh người bán')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">📋 Đơn hàng của tôi</h1>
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

    @if($sellerOrders->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            <p class="text-5xl mb-4">📋</p>
            <p>Chưa có đơn hàng nào.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($sellerOrders as $sellerOrder)
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                    {{-- Header --}}
                    <div class="flex items-center justify-between p-4 border-b border-gray-100 bg-gray-50">
                        <div class="flex items-center gap-3">
                            <div>
                                <span class="text-sm text-gray-500">Mã đơn: </span>
                                <span class="font-semibold text-gray-800">{{ $sellerOrder->order->order_code ?? '—' }}</span>
                            </div>
                            <div class="text-sm text-gray-500">
                                Người mua: {{ $sellerOrder->order->buyer->username ?? '—' }}
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-500">{{ $sellerOrder->created_at->format('d/m/Y H:i') }}</span>
                            <a href="{{ route('seller.orders.show', $sellerOrder) }}" 
                               class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                Xem chi tiết →
                            </a>
                        </div>
                    </div>

                    {{-- Sản phẩm --}}
                    <div class="divide-y divide-gray-50">
                        @foreach($sellerOrder->items as $item)
                            <div class="flex items-center gap-3 p-4">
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
                                    <div class="text-sm font-medium text-gray-800 line-clamp-1">
                                        {{ $item->product_title }}
                                    </div>
                                    @if($item->variant_name)
                                        <div class="text-xs text-gray-400">{{ $item->variant_name }}</div>
                                    @endif
                                    <div class="text-xs text-gray-500">Số lượng: {{ $item->quantity }}</div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="text-sm font-bold text-gray-800">
                                        {{ number_format($item->subtotal, 0, ',', '.') }}đ
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between p-4 border-t border-gray-100">
                        <div class="text-sm text-gray-500">
                            Tổng tiền: 
                            <span class="font-bold text-red-600 text-base">
                                {{ number_format($sellerOrder->total_amount, 0, ',', '.') }}đ
                            </span>
                        </div>
                        
                        <div class="flex items-center gap-3">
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
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColors[$sellerOrder->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $statusLabels[$sellerOrder->status] ?? $sellerOrder->status }}
                            </span>
                            
                            {{-- Nút cập nhật trạng thái --}}
                            @if($sellerOrder->status === 'pending')
                                <form action="{{ route('seller.orders.status', $sellerOrder) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" class="text-sm text-blue-600 px-3 py-1.5 rounded-lg border border-blue-200 hover:border-blue-300">
                                        Xác nhận
                                    </button>
                                </form>
                            @endif
                            
                            <a href="{{ route('seller.orders.show', $sellerOrder) }}" 
                               class="text-sm text-blue-600 hover:text-blue-800 px-3 py-1.5 rounded-lg border border-blue-200 hover:border-blue-300">
                                Chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $sellerOrders->links() }}
        </div>
    @endif
</div>
@endsection