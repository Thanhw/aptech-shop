@extends('layouts.admin')
@section('title', 'Quản lý đơn hàng')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">📋 Quản lý đơn hàng</h1>
            <p class="text-sm text-gray-500 mt-1">Tất cả đơn hàng trên hệ thống</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Mã đơn</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Người mua</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tổng tiền</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Thanh toán</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Trạng thái</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Ngày đặt</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-800">{{ $order->order_code }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $order->buyer->username ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-gray-800">
                                {{ number_format($order->total_amount, 0, ',', '.') }}đ
                            </td>
                            <td class="px-6 py-4">
                                @if($order->payment_status === 'paid')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Đã thanh toán</span>
                                @elseif($order->payment_status === 'refunded')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Đã hoàn tiền</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Chưa thanh toán</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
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
                                        'refunded' => 'bg-gray-100 text-gray-500',
                                    ];
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100' }}">
                                    {{ $statusLabels[$order->status] ?? $order->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-sm text-blue-600 hover:text-blue-800">
                                        Chi tiết
                                    </a>
                                    
                                    @if($order->status === 'pending')
                                        <form action="{{ route('admin.orders.cancel', $order) }}" method="POST"
                                              onsubmit="return confirm('Hủy đơn hàng này?');">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="text-sm text-red-500 hover:text-red-700">Hủy</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center text-gray-500">Không có đơn hàng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-6">{{ $orders->links() }}</div>
</div>
@endsection