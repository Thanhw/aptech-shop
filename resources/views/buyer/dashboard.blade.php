@extends('layouts.app')
@section('title', 'Chi tiêu của tôi')

@section('content')
    @php
        $currentUser = Auth::user() ?? Auth::guard('api')->user();
        $totalSpent = $currentUser ? \App\Models\Order::where('buyer_id', $currentUser->id)
            ->whereIn('payment_status', ['paid', 'completed'])
            ->sum('total_amount') : 0;
        $totalOrders = $currentUser ? \App\Models\Order::where('buyer_id', $currentUser->id)->count() : 0;
        $pendingOrders = $currentUser ? \App\Models\Order::where('buyer_id', $currentUser->id)
            ->whereIn('status', ['pending', 'confirmed', 'processing'])
            ->count() : 0;
        $wishlistCount = $currentUser ? \App\Models\Wishlist::where('user_id', $currentUser->id)->count() : 0;
        $recentOrders = $currentUser ? \App\Models\Order::with(['sellerOrders.seller', 'sellerOrders.items'])
            ->where('buyer_id', $currentUser->id)
            ->latest()
            ->take(5)
            ->get() : collect();
    @endphp

    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800">Chi tiêu của tôi</h1>
            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-orange-600 hover:underline">Xem tất cả đơn mua →</a>
        </div>

        {{-- Thẻ thống kê --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="text-xs text-gray-400 mb-1">Tổng chi tiêu</div>
                <div class="text-xl font-bold text-gray-800">{{ number_format($totalSpent) }}đ</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="text-xs text-gray-400 mb-1">Đơn đã mua</div>
                <div class="text-xl font-bold text-gray-800">{{ $totalOrders }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="text-xs text-gray-400 mb-1">Đang chờ xử lý</div>
                <div class="text-xl font-bold text-amber-600">{{ $pendingOrders }}</div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="text-xs text-gray-400 mb-1">Sản phẩm yêu thích</div>
                <div class="text-xl font-bold text-gray-800">{{ $wishlistCount }}</div>
            </div>
        </div>

        {{-- Lịch sử mua gần đây --}}
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Đơn mua gần đây</div>
            <div class="divide-y divide-gray-50">
                @forelse($recentOrders as $order)
                    @php
                        $firstSellerOrder = $order->sellerOrders->first();
                        $firstItem = $firstSellerOrder ? $firstSellerOrder->items->first() : null;
                        
                        $statusLabels = [
                            'pending' => 'Chờ xác nhận',
                            'confirmed' => 'Đã xác nhận',
                            'processing' => 'Đang xử lý',
                            'shipped' => 'Đang giao',
                            'delivered' => 'Đã giao',
                            'cancelled' => 'Đã hủy',
                            'refunded' => 'Đã hoàn tiền',
                        ];
                        $statusClasses = [
                            'pending' => 'bg-amber-50 text-amber-700',
                            'confirmed' => 'bg-blue-50 text-blue-700',
                            'processing' => 'bg-indigo-50 text-indigo-700',
                            'shipped' => 'bg-purple-50 text-purple-700',
                            'delivered' => 'bg-green-50 text-green-700',
                            'cancelled' => 'bg-red-50 text-red-600',
                            'refunded' => 'bg-gray-50 text-gray-600',
                        ];
                    @endphp
                    <div class="flex items-center gap-4 px-5 py-3.5">
                        <div class="flex-1 min-w-0">
                            @if($firstItem)
                                <div class="text-sm text-gray-800 line-clamp-1">
                                    {{ $firstItem->product_title }}
                                    @if($order->sellerOrders->count() > 1 || $order->sellerOrders->first()->items->count() > 1)
                                        <span class="text-gray-400 font-normal">
                                            (+{{ $order->sellerOrders->sum(fn($so) => $so->items->count()) - 1 }} sản phẩm khác)
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-400 mt-0.5">
                                    Người bán: {{ $firstSellerOrder->seller->username ?? '—' }} · 
                                    {{ $order->created_at->format('d/m/Y') }}
                                </div>
                            @else
                                <div class="text-sm text-gray-800">Đơn hàng {{ $order->order_code }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d/m/Y') }}</div>
                            @endif
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0 {{ $statusClasses[$order->status] ?? 'bg-gray-50 text-gray-600' }}">
                            {{ $statusLabels[$order->status] ?? $order->status }}
                        </span>
                        <div class="text-red-600 font-semibold text-sm shrink-0 w-32 text-right">
                            {{ number_format($order->total_amount) }}đ
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-16 text-center text-gray-500">
                        Bạn chưa có đơn hàng nào.
                        <a href="{{ route('products.index') }}" class="text-orange-500 hover:underline">Mua sắm ngay</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection