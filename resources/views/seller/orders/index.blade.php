@extends('layouts.app')
@section('title', 'Đơn hàng - Kênh người bán')

@section('content')
<div class="flex flex-col lg:flex-row gap-6">
    @include('seller.partials.sidebar')

    <div class="flex-1 min-w-0 space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-xl font-bold text-gray-800">Đơn hàng</h1>
            <p class="text-xs text-gray-500 mt-0.5">Quản lý đơn hàng từ người mua</p>
        </div>


        @if($sellerOrders->isEmpty())
        {{-- EMPTY --}}
        <div class="bg-white rounded-xl border border-gray-100 py-20 text-center">
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-orange-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-orange-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <p class="text-gray-700 font-semibold mb-1">Chưa có đơn hàng nào</p>
            <p class="text-sm text-gray-400">Đơn hàng mới sẽ xuất hiện ở đây</p>
        </div>
        @else

        {{-- STATS --}}
        @php
        $currentUserId = Auth::id();
        $counts = [
        'pending' => \App\Models\SellerOrder::where('seller_id', $currentUserId)->where('status', 'pending')->count(),
        'confirmed' => \App\Models\SellerOrder::where('seller_id', $currentUserId)->where('status', 'confirmed')->count(),
        'shipping' => \App\Models\SellerOrder::where('seller_id', $currentUserId)->whereIn('status', ['preparing', 'shipping'])->count(),
        'completed' => \App\Models\SellerOrder::where('seller_id', $currentUserId)->where('status', 'completed')->count(),
        ];
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Chờ xác nhận</div>
                        <div class="text-lg font-bold text-gray-800">{{ $counts['pending'] }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Đã xác nhận</div>
                        <div class="text-lg font-bold text-gray-800">{{ $counts['confirmed'] }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-purple-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Đang giao</div>
                        <div class="text-lg font-bold text-gray-800">{{ $counts['shipping'] }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Hoàn thành</div>
                        <div class="text-lg font-bold text-gray-800">{{ $counts['completed'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTER TABS --}}
        <div class="bg-white rounded-xl border border-gray-100 p-1.5 flex gap-1 overflow-x-auto">
            @php
            $currentStatus = request('status', 'all');
            $tabs = [
            ['key' => 'all', 'label' => 'Tất cả', 'route' => route('seller.orders.index')],
            ['key' => 'pending', 'label' => 'Chờ xác nhận', 'route' => route('seller.orders.index', ['status' => 'pending'])],
            ['key' => 'confirmed', 'label' => 'Đã xác nhận', 'route' => route('seller.orders.index', ['status' => 'confirmed'])],
            ['key' => 'shipping', 'label' => 'Đang giao', 'route' => route('seller.orders.index', ['status' => 'shipping'])],
            ['key' => 'completed', 'label' => 'Hoàn thành', 'route' => route('seller.orders.index', ['status' => 'completed'])],
            ['key' => 'cancelled', 'label' => 'Đã hủy', 'route' => route('seller.orders.index', ['status' => 'cancelled'])],
            ];
            @endphp

            @foreach($tabs as $tab)
            <a href="{{ $tab['route'] }}"
                class="flex-1 min-w-fit inline-flex items-center justify-center text-sm font-medium py-2.5 px-4 rounded-lg whitespace-nowrap transition-colors
                              {{ $currentStatus === $tab['key']
                                  ? 'bg-orange-500 text-white shadow-sm'
                                  : 'text-gray-600 hover:bg-gray-50' }}">
                {{ $tab['label'] }}
            </a>
            @endforeach
        </div>

        {{-- ORDER LIST --}}
        <div class="space-y-4">
            @foreach($sellerOrders as $sellerOrder)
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
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            'confirmed' => 'bg-blue-50 text-blue-700 border-blue-200',
            'preparing' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'shipping' => 'bg-purple-50 text-purple-700 border-purple-200',
            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'cancelled' => 'bg-red-50 text-red-600 border-red-200',
            'refunded' => 'bg-gray-50 text-gray-600 border-gray-200',
            ];

            $order = $sellerOrder->order;
            $buyer = $order->buyer ?? null;
            @endphp

            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">

                {{-- Header --}}
                <div class="flex items-center justify-between p-4 border-b border-gray-100 bg-gray-50/50 flex-wrap gap-2">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-orange-100 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-sm font-bold text-gray-800">
                                    #{{ $order->order_code ?? '—' }}-{{ $sellerOrder->id }}
                                </span>
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border
                                                     {{ $statusColors[$sellerOrder->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                    {{ $statusLabels[$sellerOrder->status] ?? $sellerOrder->status }}
                                </span>
                            </div>
                            <div class="text-xs text-gray-400 mt-0.5 flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                {{ $buyer->username ?? 'Khách' }}
                                <span>·</span>
                                {{ $sellerOrder->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('seller.orders.show', $sellerOrder) }}"
                        class="text-sm text-orange-600 hover:text-orange-700 font-medium inline-flex items-center gap-1 shrink-0">
                        Chi tiết
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                {{-- Items --}}
                <div class="divide-y divide-gray-50">
                    @foreach($sellerOrder->items as $item)
                    <div class="flex items-center gap-3 p-4">
                        <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($item->product && $item->product->images->first())
                            <img src="{{ asset('storage/' . $item->product->images->first()->path) }}"
                                alt="{{ $item->product_title }}"
                                class="w-full h-full object-cover">
                            @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            @endif
                        </div>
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
                            <div class="text-red-600 font-bold text-sm">
                                {{ number_format($item->subtotal, 0, ',', '.') }}đ
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-between p-4 border-t border-gray-100 bg-gray-50/50 flex-wrap gap-3">
                    <div class="text-sm text-gray-500">
                        <span class="text-xs text-gray-400">Tổng hàng:</span>
                        <span class="font-medium text-gray-700 ml-1">
                            {{ number_format($sellerOrder->subtotal, 0, ',', '.') }}đ
                        </span>
                        @if($sellerOrder->commission_fee > 0)
                        <span class="text-xs text-gray-400 ml-2">·</span>
                        <span class="text-xs text-gray-400 ml-1">Phí nền tảng:</span>
                        <span class="text-xs text-orange-600 font-medium">
                            -{{ number_format($sellerOrder->commission_fee, 0, ',', '.') }}đ
                        </span>
                        @endif
                        <span class="text-xs text-gray-400 ml-2">·</span>
                        <span class="text-xs text-gray-400 ml-1">Thực nhận:</span>
                        <span class="font-bold text-red-600 text-base ml-1">
                            {{ number_format($sellerOrder->total_amount, 0, ',', '.') }}đ
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        @if($sellerOrder->status === 'pending')
                        <form action="{{ route('seller.orders.status', $sellerOrder) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="confirmed">
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-sm text-white bg-blue-500 hover:bg-blue-600 font-medium px-4 py-2 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Xác nhận đơn
                            </button>
                        </form>
                        @endif

                        @if($sellerOrder->status === 'confirmed')
                        <form action="{{ route('seller.orders.status', $sellerOrder) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="preparing">
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-sm text-white bg-indigo-500 hover:bg-indigo-600 font-medium px-4 py-2 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                Chuẩn bị hàng
                            </button>
                        </form>
                        @endif

                        @if($sellerOrder->status === 'preparing')
                        <form action="{{ route('seller.orders.status', $sellerOrder) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="shipping">
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-sm text-white bg-purple-500 hover:bg-purple-600 font-medium px-4 py-2 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                </svg>
                                Giao hàng
                            </button>
                        </form>
                        @endif

                        <a href="{{ route('seller.orders.show', $sellerOrder) }}"
                            class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 px-4 py-2 rounded-lg transition-colors">
                            Chi tiết
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($sellerOrders->hasPages())
        <div>{{ $sellerOrders->appends(request()->query())->links() }}</div>
        @endif
        @endif
    </div>
</div>
@endsection