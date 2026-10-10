@extends('layouts.app')
@section('title', 'Chi tiêu của tôi')

@section('content')
@php
    $currentUser = Auth::user() ?? Auth::guard('api')->user();

    if (! $currentUser) {
        return redirect()->route('login');
    }

    // ==== THỐNG KÊ ====
    $totalSpent = \App\Models\Order::where('buyer_id', $currentUser->id)
        ->whereIn('payment_status', ['paid', 'completed'])
        ->sum('total_amount');

    $totalOrders = \App\Models\Order::where('buyer_id', $currentUser->id)->count();

    $pendingOrders = \App\Models\Order::where('buyer_id', $currentUser->id)
        ->whereIn('status', ['pending', 'confirmed', 'processing'])
        ->count();

    $completedOrders = \App\Models\Order::where('buyer_id', $currentUser->id)
        ->where('status', 'completed')
        ->count();

    $cancelledOrders = \App\Models\Order::where('buyer_id', $currentUser->id)
        ->whereIn('status', ['cancelled', 'refunded'])
        ->count();

    $wishlistCount = \App\Models\Wishlist::where('user_id', $currentUser->id)->count();

    // Đơn hàng theo tháng (6 tháng gần nhất) cho chart
    $monthlySpending = collect(range(5, 0))->map(function ($i) use ($currentUser) {
        $month = now()->subMonths($i);
        $total = \App\Models\Order::where('buyer_id', $currentUser->id)
            ->whereIn('payment_status', ['paid', 'completed'])
            ->whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->sum('total_amount');

        return [
            'label' => $month->format('m/Y'),
            'short' => $month->format('M'),
            'total' => $total,
        ];
    });

    $maxMonthly = max($monthlySpending->max('total'), 1);

    // Filter từ query
    $filter = request('filter', 'all');
    $query = \App\Models\Order::with(['sellerOrders.seller', 'sellerOrders.items'])
        ->where('buyer_id', $currentUser->id);

    if ($filter === 'pending') {
        $query->whereIn('status', ['pending', 'confirmed', 'processing']);
    } elseif ($filter === 'completed') {
        $query->where('status', 'completed');
    } elseif ($filter === 'cancelled') {
        $query->whereIn('status', ['cancelled', 'refunded']);
    }

    $orders = $query->latest()->paginate(10)->withQueryString();
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Chi tiêu của tôi</h1>
                <p class="text-sm text-gray-500 mt-0.5">Theo dõi chi tiêu và lịch sử mua hàng</p>
            </div>
        </div>

        <a href="{{ route('orders.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:border-orange-300 hover:bg-orange-50 text-gray-700 hover:text-orange-600 font-medium text-sm px-4 py-2.5 rounded-full transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            Xem tất cả đơn mua
        </a>
    </div>

    {{-- ==================== THỐNG KÊ CHÍNH ==================== --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        {{-- Tổng chi tiêu - TO --}}
        <div class="md:col-span-2 bg-gradient-to-br from-orange-500 via-orange-400 to-amber-500 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
            <div class="pointer-events-none absolute -left-8 -top-8 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute right-4 -bottom-8 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>

            <div class="relative">
                <div class="flex items-center gap-2 text-sm text-white/80 mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Tổng chi tiêu
                </div>
                <div class="text-4xl font-bold tracking-tight mb-2">
                    {{ number_format($totalSpent, 0, ',', '.') }}đ
                </div>
                <div class="text-xs text-white/80">
                    Từ {{ $totalOrders }} đơn hàng
                </div>
            </div>
        </div>

        {{-- Số dư / Ví --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 flex flex-col justify-between">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <div class="text-xs text-gray-500">Số dư ví</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-800">
                    {{ number_format($currentUser->wallet?->balance ?? 0, 0, ',', '.') }}đ
                </div>
                <a href="{{ route('wallet.index') }}"
                   class="inline-flex items-center gap-1 text-xs text-orange-600 hover:text-orange-700 font-medium mt-2">
                    Quản lý ví
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- ==================== THỐNG KÊ NHANH ==================== --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        {{-- Đơn hàng --}}
        <a href="{{ route('orders.index') }}"
           class="group bg-white rounded-xl border border-gray-200 p-4 hover:border-orange-300 transition-colors">
            <div class="flex items-center justify-between mb-2">
                <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-orange-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
            <div class="text-xs text-gray-500">Tổng đơn</div>
            <div class="text-lg font-bold text-gray-800">{{ $totalOrders }}</div>
        </a>

        {{-- Đang xử lý --}}
        <a href="{{ route('orders.index', ['status' => 'pending']) }}"
           class="group bg-white rounded-xl border border-gray-200 p-4 hover:border-amber-300 transition-colors">
            <div class="flex items-center justify-between mb-2">
                <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-amber-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
            <div class="text-xs text-gray-500">Đang xử lý</div>
            <div class="text-lg font-bold text-amber-600">{{ $pendingOrders }}</div>
        </a>

        {{-- Hoàn thành --}}
        <a href="{{ route('orders.index', ['status' => 'completed']) }}"
           class="group bg-white rounded-xl border border-gray-200 p-4 hover:border-emerald-300 transition-colors">
            <div class="flex items-center justify-between mb-2">
                <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-emerald-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
            <div class="text-xs text-gray-500">Hoàn thành</div>
            <div class="text-lg font-bold text-emerald-600">{{ $completedOrders }}</div>
        </a>

        {{-- Yêu thích --}}
        <a href="{{ route('wishlist.index') }}"
           class="group bg-white rounded-xl border border-gray-200 p-4 hover:border-rose-300 transition-colors">
            <div class="flex items-center justify-between mb-2">
                <div class="w-9 h-9 rounded-lg bg-rose-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 group-hover:text-rose-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
            <div class="text-xs text-gray-500">Yêu thích</div>
            <div class="text-lg font-bold text-gray-800">{{ $wishlistCount }}</div>
        </a>
    </div>

    {{-- ==================== BIỂU ĐỒ CHI TIÊU 6 THÁNG ==================== --}}
    @if($totalSpent > 0)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                    <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Chi tiêu 6 tháng gần đây</h2>
                </div>
                <span class="text-xs text-gray-400">Tổng: {{ number_format($monthlySpending->sum('total'), 0, ',', '.') }}đ</span>
            </div>

            <div class="flex items-end justify-between gap-2 h-40">
                @foreach($monthlySpending as $month)
                    @php
                        $height = $maxMonthly > 0 ? ($month['total'] / $maxMonthly) * 100 : 0;
                        $height = max($height, 4); // Tối thiểu 4% để thấy cột
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 group">
                        <div class="w-full relative flex-1 flex items-end">
                            {{-- Tooltip khi hover --}}
                            <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] px-2 py-1 rounded whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                                {{ number_format($month['total'], 0, ',', '.') }}đ
                            </div>
                            <div class="w-full rounded-t-lg transition-all duration-500
                                        {{ $month['total'] > 0 ? 'bg-gradient-to-t from-orange-500 to-orange-400 group-hover:from-orange-600 group-hover:to-orange-500' : 'bg-gray-100' }}"
                                 style="height: {{ $height }}%;"></div>
                        </div>
                        <div class="text-[10px] text-gray-400 font-medium">{{ $month['short'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ==================== ĐƠN MUA GẦN ĐÂY ==================== --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Header + Filter --}}
        <div class="px-5 py-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Đơn mua gần đây</h2>
            </div>

            {{-- Filter tabs --}}
            <div class="flex gap-1 bg-gray-50 p-1 rounded-full">
                @php
                    $filters = [
                        'all'       => 'Tất cả',
                        'pending'   => 'Đang xử lý',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy',
                    ];
                @endphp
                @foreach($filters as $key => $label)
                    <a href="{{ route('buyer.dashboard', array_filter(['filter' => $key !== 'all' ? $key : null])) }}"
                       class="text-xs font-medium px-3 py-1.5 rounded-full transition-colors
                              {{ $filter === $key
                                  ? 'bg-white text-orange-600 shadow-sm'
                                  : 'text-gray-600 hover:text-gray-800' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- List --}}
        @forelse($orders as $order)
            @php
                $firstSellerOrder = $order->sellerOrders->first();
                $firstItem = $firstSellerOrder?->items->first();
                $totalItems = $order->sellerOrders->sum(fn($so) => $so->items->count());

                $statusLabels = [
                    'pending'    => 'Chờ xác nhận',
                    'confirmed'  => 'Đã xác nhận',
                    'processing' => 'Đang xử lý',
                    'shipping'   => 'Đang giao',
                    'shipped'    => 'Đang giao',
                    'delivered'  => 'Đã giao',
                    'completed'  => 'Hoàn thành',
                    'cancelled'  => 'Đã hủy',
                    'refunded'   => 'Đã hoàn tiền',
                ];
                $statusClasses = [
                    'pending'    => 'bg-amber-50 text-amber-700 border-amber-200',
                    'confirmed'  => 'bg-blue-50 text-blue-700 border-blue-200',
                    'processing' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                    'shipping'   => 'bg-purple-50 text-purple-700 border-purple-200',
                    'shipped'    => 'bg-purple-50 text-purple-700 border-purple-200',
                    'delivered'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'completed'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'cancelled'  => 'bg-red-50 text-red-600 border-red-200',
                    'refunded'   => 'bg-gray-50 text-gray-600 border-gray-200',
                ];
            @endphp

            <a href="{{ route('orders.show', $order->id) }}"
               class="flex items-center gap-4 px-5 py-4 border-b border-gray-50 last:border-b-0 hover:bg-gray-50 transition-colors">

                {{-- Ảnh sản phẩm đầu tiên --}}
                <div class="w-14 h-14 rounded-xl bg-gray-100 overflow-hidden shrink-0 flex items-center justify-center">
                    @if($firstItem && $firstItem->product && $firstItem->product->images->first())
                        <img src="{{ asset('storage/' . $firstItem->product->images->first()->path) }}"
                             alt="{{ $firstItem->product_title }}"
                             class="w-full h-full object-cover">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    @endif
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-[11px] text-gray-400 font-medium">
                            #{{ $order->order_code }}
                        </span>
                        <span class="text-[11px] text-gray-300">·</span>
                        <span class="text-[11px] text-gray-400">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    @if($firstItem)
                        <div class="text-sm font-medium text-gray-800 truncate">
                            {{ $firstItem->product_title }}
                            @if($totalItems > 1)
                                <span class="text-gray-400 font-normal">
                                    và {{ $totalItems - 1 }} sản phẩm khác
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="text-sm font-medium text-gray-800">Đơn hàng</div>
                    @endif

                    @if($firstSellerOrder && $firstSellerOrder->seller)
                        <div class="flex items-center gap-1 text-xs text-gray-500 mt-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            {{ $firstSellerOrder->seller->username }}
                        </div>
                    @endif
                </div>

                {{-- Status --}}
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full border shrink-0
                             {{ $statusClasses[$order->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                    {{ $statusLabels[$order->status] ?? $order->status }}
                </span>

                {{-- Total --}}
                <div class="text-right shrink-0 min-w-[100px]">
                    <div class="text-red-600 font-bold text-sm">
                        {{ number_format($order->total_amount, 0, ',', '.') }}đ
                    </div>
                    <div class="text-[10px] text-gray-400 mt-0.5">
                        {{ $order->payment_method ?? 'COD' }}
                    </div>
                </div>

                {{-- Arrow --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @empty
            {{-- Empty state --}}
            <div class="py-20 text-center">
                <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <p class="text-gray-600 font-medium mb-1">
                    @if($filter === 'all')
                        Bạn chưa có đơn hàng nào
                    @else
                        Không có đơn hàng nào phù hợp
                    @endif
                </p>
                <p class="text-sm text-gray-400 mb-5">Khám phá hàng ngàn sản phẩm chất lượng</p>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Mua sắm ngay
                </a>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($orders->hasPages())
        <div>{{ $orders->links() }}</div>
    @endif

</div>
@endsection