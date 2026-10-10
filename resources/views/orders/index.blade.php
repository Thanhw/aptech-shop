@extends('layouts.app')
@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Đơn hàng của tôi</h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ $totalOrders > 0 ? $totalOrders . ' đơn hàng' : 'Chưa có đơn hàng nào' }}
                </p>
            </div>
        </div>

        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-orange-600 px-4 py-2.5 rounded-full border border-gray-200 hover:border-orange-300 hover:bg-orange-50 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            Mua sắm
        </a>
    </div>

    @if($sellerOrders->isEmpty())
        {{-- EMPTY --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-20 text-center">
            <div class="w-24 h-24 mx-auto mb-5 rounded-full bg-orange-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-orange-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <p class="text-gray-700 font-semibold mb-1">Bạn chưa có đơn hàng nào</p>
            <p class="text-sm text-gray-400 mb-6">Khám phá hàng ngàn sản phẩm chất lượng</p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-6 py-3 rounded-full transition-colors shadow-sm">
                Mua sắm ngay
            </a>
        </div>
    @else

        {{-- ==================== FILTER TABS ==================== --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-1.5 flex gap-1 overflow-x-auto">
            @php
                $tabs = [
                    ['key' => 'all',       'label' => 'Tất cả',      'count' => $totalOrders,               'route' => route('orders.index')],
                    ['key' => 'pending',   'label' => 'Chờ xác nhận','count' => $statusCounts['pending'],   'route' => route('orders.index', ['status' => 'pending'])],
                    ['key' => 'shipping',  'label' => 'Đang giao',   'count' => $statusCounts['shipping'],  'route' => route('orders.index', ['status' => 'shipping'])],
                    ['key' => 'completed', 'label' => 'Hoàn thành',  'count' => $statusCounts['completed'], 'route' => route('orders.index', ['status' => 'completed'])],
                    ['key' => 'cancelled', 'label' => 'Đã hủy',      'count' => $statusCounts['cancelled'], 'route' => route('orders.index', ['status' => 'cancelled'])],
                ];
                $currentStatus = request('status', 'all');
            @endphp
            @foreach($tabs as $tab)
                <a href="{{ $tab['route'] }}"
                   class="flex-1 min-w-fit inline-flex items-center justify-center gap-2 text-sm font-medium py-2.5 px-4 rounded-xl whitespace-nowrap transition-colors
                          {{ $currentStatus === $tab['key'] ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                    {{ $tab['label'] }}
                    @if($tab['count'] > 0)
                        <span class="text-xs px-1.5 py-0.5 rounded-full
                                     {{ $currentStatus === $tab['key'] ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500' }}">
                            {{ $tab['count'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- ==================== SELLER ORDER LIST ==================== --}}
        <div class="space-y-4">
            @foreach($sellerOrders as $so)
                @php
                    $order = $so->order;
                    $seller = $so->seller;

                    $totalItems = $so->items->count();
                    $previewItems = $so->items->take(2);
                    $remainingCount = max(0, $totalItems - 2);

                    $statusLabels = [
                        'pending'   => 'Chờ xác nhận',
                        'confirmed' => 'Đã xác nhận',
                        'preparing' => 'Đang chuẩn bị',
                        'shipping'  => 'Đang giao',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy',
                        'refunded'  => 'Đã hoàn tiền',
                    ];
                    $statusColors = [
                        'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                        'confirmed' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'preparing' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                        'shipping'  => 'bg-purple-50 text-purple-700 border-purple-200',
                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'cancelled' => 'bg-red-50 text-red-600 border-red-200',
                        'refunded'  => 'bg-gray-50 text-gray-600 border-gray-200',
                    ];

                    $displayCode = $order->order_code . '-' . $so->id;
                @endphp

                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow">

                    {{-- Header --}}
                    <div class="flex items-center justify-between p-4 border-b border-gray-100 bg-gray-50/50 flex-wrap gap-2">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-lg bg-orange-100 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="{{ $seller && $seller->store ? route('stores.show', $seller->store) : '#' }}"
                                       class="text-sm font-bold text-gray-800 hover:text-orange-600 transition-colors truncate">
                                        {{ $seller->username ?? 'Người bán' }}
                                    </a>
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border {{ $statusColors[$so->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                        {{ $statusLabels[$so->status] ?? $so->status }}
                                    </span>
                                </div>
                                <div class="text-xs text-gray-400 mt-0.5">
                                    Mã đơn: <strong class="text-gray-600">{{ $displayCode }}</strong>
                                    · {{ $order->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('orders.show', $so->id) }}"
                           class="inline-flex items-center gap-1 text-sm text-orange-600 hover:text-orange-700 font-medium shrink-0">
                            Xem chi tiết
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    {{-- Products --}}
                    <div class="divide-y divide-gray-50">
                        @foreach($previewItems as $item)
                            <div class="flex items-center gap-4 p-4">
                                <a href="{{ $item->product ? route('products.show', $item->product->id) : '#' }}"
                                   class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 shrink-0 group">
                                    @if($item->product && $item->product->images->first())
                                        <img src="{{ asset('storage/' . $item->product->images->first()->path) }}"
                                             alt="{{ $item->product_title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                    @endif
                                </a>

                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium text-gray-800 line-clamp-2">
                                        {{ $item->product_title }}
                                    </div>
                                    @if($item->variant_name)
                                        <div class="inline-block text-xs text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded mt-1">
                                            {{ $item->variant_name }}
                                        </div>
                                    @endif
                                    <div class="flex items-center gap-2 text-xs text-gray-400 mt-1">
                                        <span>{{ number_format($item->unit_price, 0, ',', '.') }}đ</span>
                                        <span>×</span>
                                        <span class="font-medium text-gray-600">{{ $item->quantity }}</span>
                                    </div>
                                </div>

                                <div class="text-right shrink-0">
                                    <div class="text-sm font-semibold text-gray-700 shrink-0">
                                        {{ number_format($item->unit_price, 0, ',', '.') }}đ
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if($remainingCount > 0)
                            <a href="{{ route('orders.show', $so->id) }}"
                               class="flex items-center justify-center gap-2 p-3 text-sm text-orange-600 hover:bg-orange-50 font-medium transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                Xem thêm {{ $remainingCount }} sản phẩm khác
                            </a>
                        @endif
                    </div>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between p-4 border-t border-gray-100 bg-gray-50/50 flex-wrap gap-3">
                        <div class="flex items-center gap-4 text-xs text-gray-500">
                            <span class="inline-flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                {{ $totalItems }} sản phẩm
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                {{ $order->payment_method === 'cod' ? 'COD' : ucfirst($order->payment_method) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-500">Tổng:</span>
                            <span class="text-lg font-bold text-red-600">
                                {{ number_format($so->total_amount, 0, ',', '.') }}đ
                            </span>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-2 p-3 border-t border-gray-100">
                        @if(in_array($so->status, ['pending', 'confirmed']))
                            <form action="{{ route('orders.cancel', $so->id) }}" method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn hủy đơn từ shop này?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 text-sm text-red-600 hover:text-red-700 font-medium px-3 py-2 rounded-lg hover:bg-red-50 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Hủy đơn
                                </button>
                            </form>
                        @endif

                        @if($so->status === 'shipping')
                            <form action="{{ route('orders.confirm', $so->id) }}" method="POST"
                                  onsubmit="return confirm('Bạn đã nhận được hàng từ shop này?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 text-sm text-emerald-600 hover:text-emerald-700 font-medium px-3 py-2 rounded-lg hover:bg-emerald-50 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Đã nhận hàng
                                </button>
                            </form>
                        @endif

                        @if($so->status === 'completed')
                            <a href="{{ route('products.index') }}"
                               class="inline-flex items-center gap-1.5 text-sm text-orange-600 hover:text-orange-700 font-medium px-3 py-2 rounded-lg hover:bg-orange-50 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                                Mua lại
                            </a>
                        @endif

                        <a href="{{ route('orders.show', $so->id) }}"
                           class="inline-flex items-center gap-1.5 text-sm font-medium text-white bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-lg transition-colors">
                            Xem chi tiết
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $sellerOrders->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection