@extends('layouts.app')
@section('title', 'Tổng quan - Kênh người bán')

@section('content')
    @php
        $currentUser = Auth::user();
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
            
            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h1 class="text-xl font-bold text-gray-800">Tổng quan</h1>
                
                @if(Auth::user()->store)
                    <a href="{{ route('seller.store.edit') }}" 
                       class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2 rounded-lg transition-colors w-fit">
                        Chỉnh sửa Shop
                    </a>
                @endif
            </div>

            {{-- Thẻ thống kê --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Doanh thu</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalRevenue, 0, ',', '.') }}đ</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Đơn đã bán</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalOrders) }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Sản phẩm đang bán</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($activeProducts) }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-xs text-gray-400 mb-1">Tổng lượt xem</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalViews) }}</div>
                </div>
            </div>

            {{-- Đơn hàng gần đây --}}
            <div class="bg-white rounded-xl border border-gray-100">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <div class="text-sm font-semibold text-gray-700">Đơn hàng gần đây</div>
                    <a href="{{ route('seller.orders.index') }}" class="text-xs text-orange-600 hover:text-orange-700 font-medium">
                        Xem tất cả →
                    </a>
                </div>
                
                @forelse($recentOrders as $sellerOrder)
                    <a href="{{ route('seller.orders.show', $sellerOrder) }}" 
                       class="flex items-center justify-between px-5 py-3 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition-colors">
                        <div>
                            <div class="text-sm font-medium text-gray-800">
                                {{ $sellerOrder->order->order_code ?? '—' }}
                            </div>
                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ $sellerOrder->order->buyer->username ?? '—' }} · {{ $sellerOrder->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div class="text-right shrink-0 ml-3">
                            <div class="text-sm font-bold text-red-600">
                                {{ number_format($sellerOrder->total_amount, 0, ',', '.') }}đ
                            </div>
                            @php
                                $statusLabels = [
                                    'pending' => 'Chờ xác nhận',
                                    'confirmed' => 'Đã xác nhận',
                                    'preparing' => 'Đang chuẩn bị',
                                    'shipping' => 'Đang giao',
                                    'completed' => 'Hoàn thành',
                                    'cancelled' => 'Đã hủy',
                                ];
                            @endphp
                            <span class="text-xs text-gray-400">
                                {{ $statusLabels[$sellerOrder->status] ?? $sellerOrder->status }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="text-center text-gray-500 py-8 text-sm">
                        Chưa có đơn hàng nào.
                    </div>
                @endforelse
            </div>

            {{-- Sản phẩm bán chạy --}}
            <div class="bg-white rounded-xl border border-gray-100">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <div class="text-sm font-semibold text-gray-700">Sản phẩm bán chạy</div>
                    <a href="{{ route('seller.products.index') }}" class="text-xs text-orange-600 hover:text-orange-700 font-medium">
                        Xem tất cả →
                    </a>
                </div>
                
                @forelse($topProducts as $product)
                    <a href="{{ route('products.show', $product->id) }}" 
                       class="flex items-center gap-4 px-5 py-3 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition-colors">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}" 
                                     alt="{{ $product->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-gray-300 text-xs">No image</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm text-gray-800 line-clamp-1">{{ $product->title }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">{{ $product->sold_count ?? 0 }} đã bán</div>
                        </div>
                        <div class="text-sm font-semibold text-red-600 shrink-0">
                            {{ number_format($product->price, 0, ',', '.') }}đ
                        </div>
                    </a>
                @empty
                    <div class="text-center text-gray-500 py-8 text-sm">
                        Chưa có sản phẩm nào.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection