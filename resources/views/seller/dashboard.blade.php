@extends('layouts.app')
@section('title', 'Tổng quan - Kênh người bán')

@section('content')
    @php
        $currentUser = Auth::user() ?? Auth::guard('api')->user();
        $sellerId = $currentUser->id;
        
        $totalRevenue = \App\Models\SellerOrder::where('seller_id', $sellerId)
            ->whereIn('status', ['delivered', 'completed'])
            ->sum('total_amount');
        $totalOrders = \App\Models\SellerOrder::where('seller_id', $sellerId)->count();
        $activeProducts = \App\Models\Product::where('seller_id', $sellerId)
            ->where('status', 'active')
            ->count();
        $totalViews = \App\Models\Product::where('seller_id', $sellerId)->sum('views');
        
        $recentOrders = \App\Models\SellerOrder::with(['order.buyer', 'items.product'])
            ->where('seller_id', $sellerId)
            ->latest()
            ->take(5)
            ->get();
            
        $topProducts = \App\Models\Product::withCount(['orderItems as sold_count' => function($q) {
                $q->whereHas('sellerOrder', function($sq) {
                    $sq->whereIn('status', ['delivered', 'completed']);
                });
            }])
            ->where('seller_id', $sellerId)
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();
    @endphp

    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0 space-y-6">
            <h1 class="text-xl font-bold text-gray-800">Tổng quan</h1>

            {{-- Thẻ thống kê --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Doanh thu</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalRevenue) }}đ</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Đơn đã bán</div>
                    <div class="text-xl font-bold text-gray-800">{{ $totalOrders }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Sản phẩm đang bán</div>
                    <div class="text-xl font-bold text-gray-800">{{ $activeProducts }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Tổng lượt xem</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalViews) }}</div>
                </div>
            </div>

            {{-- Đơn hàng gần đây --}}
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <div class="text-sm font-semibold text-gray-700 mb-4">Đơn hàng gần đây</div>
                @forelse($recentOrders as $sellerOrder)
                    <div class="flex items-center justify-between py-3 border-b border-gray-50">
                        <div>
                            <div class="text-sm font-medium">{{ $sellerOrder->order->order_code }}</div>
                            <div class="text-xs text-gray-400">
                                {{ $sellerOrder->order->buyer->username ?? '—' }} · {{ $sellerOrder->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-bold text-red-600">{{ number_format($sellerOrder->total_amount) }}đ</div>
                            <span class="text-xs text-gray-400">{{ $sellerOrder->status }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-8">Chưa có đơn hàng nào.</div>
                @endforelse
            </div>

            {{-- Sản phẩm bán chạy --}}
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 text-sm font-semibold text-gray-700">Sản phẩm bán chạy</div>
                @forelse($topProducts as $product)
                    <div class="flex items-center gap-4 px-5 py-3 border-b border-gray-50">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}" class="w-full h-full object-cover">
                            @else
                                <span>📦</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm text-gray-800 line-clamp-1">{{ $product->title }}</div>
                            <div class="text-xs text-gray-400">{{ $product->sold_count ?? 0 }} đã bán</div>
                        </div>
                        <div class="text-sm font-semibold text-red-600">{{ number_format($product->price) }}đ</div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-8">Chưa có sản phẩm nào.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection