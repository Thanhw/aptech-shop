@extends('layouts.admin')
@section('title', 'Quản lý đơn hàng')

@section('content')
<div class="space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Quản lý đơn hàng</h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Tổng <strong class="text-gray-700">{{ $orders->total() }}</strong> đơn hàng trên hệ thống
            </p>
        </div>
    </div>

    {{-- ==================== STATS ==================== --}}
    @php
        $stats = [
            'pending'    => \App\Models\Order::where('status', 'pending')->count(),
            'shipping'   => \App\Models\Order::whereIn('status', ['confirmed', 'processing', 'shipping'])->count(),
            'completed'  => \App\Models\Order::where('status', 'completed')->count(),
            'cancelled'  => \App\Models\Order::whereIn('status', ['cancelled', 'refunded'])->count(),
        ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Chờ xác nhận</div>
                    <div class="text-lg font-bold text-amber-600">{{ number_format($stats['pending']) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-purple-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đang giao</div>
                    <div class="text-lg font-bold text-purple-600">{{ number_format($stats['shipping']) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Hoàn thành</div>
                    <div class="text-lg font-bold text-emerald-600">{{ number_format($stats['completed']) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đã hủy</div>
                    <div class="text-lg font-bold text-red-600">{{ number_format($stats['cancelled']) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== FILTER ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[240px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Tìm kiếm</label>
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search"
                           value="{{ request('search') }}"
                           placeholder="Tìm mã đơn hàng, người mua..."
                           class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                </div>
            </div>

            <div class="min-w-[180px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Trạng thái</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending"    {{ request('status') === 'pending'    ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="confirmed"  {{ request('status') === 'confirmed'  ? 'selected' : '' }}>Đã xác nhận</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="shipping"   {{ request('status') === 'shipping'   ? 'selected' : '' }}>Đang giao</option>
                    <option value="completed"  {{ request('status') === 'completed'  ? 'selected' : '' }}>Hoàn thành</option>
                    <option value="cancelled"  {{ request('status') === 'cancelled'  ? 'selected' : '' }}>Đã hủy</option>
                    <option value="refunded"   {{ request('status') === 'refunded'   ? 'selected' : '' }}>Đã hoàn tiền</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Lọc
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.orders.index') }}"
                       class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Xóa lọc
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ==================== TABLE ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Mã đơn</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Người mua</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Tổng tiền</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Thanh toán</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Trạng thái</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Ngày đặt</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wide">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        @php
                            $statusLabels = [
                                'pending'    => 'Chờ xác nhận',
                                'confirmed'  => 'Đã xác nhận',
                                'processing' => 'Đang xử lý',
                                'shipping'   => 'Đang giao',
                                'completed'  => 'Hoàn thành',
                                'cancelled'  => 'Đã hủy',
                                'refunded'   => 'Đã hoàn tiền',
                            ];
                            $statusColors = [
                                'pending'    => 'bg-amber-50 text-amber-700 border-amber-200',
                                'confirmed'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                'processing' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'shipping'   => 'bg-purple-50 text-purple-700 border-purple-200',
                                'completed'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'cancelled'  => 'bg-red-50 text-red-600 border-red-200',
                                'refunded'   => 'bg-gray-50 text-gray-600 border-gray-200',
                            ];

                            $paymentLabels = [
                                'paid'     => 'Đã thanh toán',
                                'unpaid'   => 'Chưa thanh toán',
                                'refunded' => 'Đã hoàn tiền',
                                'failed'   => 'Thất bại',
                            ];
                            $paymentColors = [
                                'paid'     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'unpaid'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                'refunded' => 'bg-gray-50 text-gray-600 border-gray-200',
                                'failed'   => 'bg-red-50 text-red-600 border-red-200',
                            ];
                        @endphp

                        <tr class="hover:bg-gray-50 transition-colors">
                            {{-- Order code --}}
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="text-sm font-mono font-bold text-gray-800 hover:text-orange-600 transition-colors">
                                    #{{ $order->order_code }}
                                </a>
                            </td>

                            {{-- Buyer --}}
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-700">{{ $order->buyer->username ?? '—' }}</div>
                                <div class="text-xs text-gray-400">{{ $order->buyer->email ?? '' }}</div>
                            </td>

                            {{-- Total --}}
                            <td class="px-4 py-3 text-sm font-bold text-red-600">
                                {{ number_format(round($order->total_amount), 0, ',', '.') }}đ
                            </td>

                            {{-- Payment status --}}
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $paymentColors[$order->payment_status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                    {{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}
                                </span>
                            </td>

                            {{-- Order status --}}
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $statusColors[$order->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                    {{ $statusLabels[$order->status] ?? $order->status }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td class="px-4 py-3">
                                <div class="text-xs text-gray-600">{{ $order->created_at->format('d/m/Y') }}</div>
                                <div class="text-[10px] text-gray-400">{{ $order->created_at->format('H:i') }}</div>
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                       class="w-8 h-8 rounded-lg hover:bg-blue-50 flex items-center justify-center text-gray-400 hover:text-blue-600 transition-colors"
                                       title="Xem chi tiết">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    @if($order->status === 'pending')
                                        <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Hủy đơn hàng này?');">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors"
                                                    title="Hủy đơn">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-16 text-center">
                                <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-gray-50 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium">Không có đơn hàng nào</p>
                                <p class="text-sm text-gray-400 mt-1">Đơn hàng sẽ xuất hiện khi khách đặt</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                {{ $orders->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

</div>
@endsection