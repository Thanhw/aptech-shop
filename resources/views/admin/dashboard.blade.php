@extends('layouts.admin')
@section('title', 'Tổng quan - Quản trị')

@section('content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">Tổng quan hệ thống</h1>

    {{-- Thống kê - Clickable --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Tổng người dùng --}}
        <a href="{{ route('admin.users.index') }}" 
           class="bg-white rounded-xl border border-gray-100 p-4 hover:shadow-lg hover:border-orange-300 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">Tổng người dùng</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalUsers) }}</div>
                </div>
                <span class="text-2xl group-hover:scale-110 transition-transform">👥</span>
            </div>
        </a>

        {{-- Người bán --}}
        <a href="{{ route('admin.sellers.index') }}" 
           class="bg-white rounded-xl border border-gray-100 p-4 hover:shadow-lg hover:border-orange-300 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">Người bán</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalSellers) }}</div>
                </div>
                <span class="text-2xl group-hover:scale-110 transition-transform">🏪</span>
            </div>
        </a>

        {{-- Tổng sản phẩm --}}
        <a href="{{ route('admin.products.index') }}" 
           class="bg-white rounded-xl border border-gray-100 p-4 hover:shadow-lg hover:border-orange-300 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">Tổng sản phẩm</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalProducts) }}</div>
                </div>
                <span class="text-2xl group-hover:scale-110 transition-transform">📦</span>
            </div>
        </a>

        {{-- Tổng cửa hàng --}}
        <a href="{{ route('admin.stores.index') }}" 
           class="bg-white rounded-xl border border-gray-100 p-4 hover:shadow-lg hover:border-orange-300 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">Tổng cửa hàng</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalStores) }}</div>
                </div>
                <span class="text-2xl group-hover:scale-110 transition-transform">🏬</span>
            </div>
        </a>

        {{-- Tổng đơn hàng --}}
        <a href="{{ route('admin.orders.index') }}" 
           class="bg-white rounded-xl border border-gray-100 p-4 hover:shadow-lg hover:border-orange-300 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">Tổng đơn hàng</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($totalOrders) }}</div>
                </div>
                <span class="text-2xl group-hover:scale-110 transition-transform">📋</span>
            </div>
        </a>

        {{-- Doanh thu --}}
        <a href="{{ route('admin.cashflow') }}" 
           class="bg-white rounded-xl border border-gray-100 p-4 hover:shadow-lg hover:border-orange-300 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">Doanh thu</div>
                    <div class="text-xl font-bold text-green-600">{{ number_format($totalRevenue) }}đ</div>
                </div>
                <span class="text-2xl group-hover:scale-110 transition-transform">💰</span>
            </div>
        </a>

        {{-- Báo cáo chờ xử lý --}}
        <a href="{{ route('admin.reports.index') }}" 
           class="bg-white rounded-xl border border-gray-100 p-4 hover:shadow-lg hover:border-orange-300 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">Báo cáo chờ xử lý</div>
                    <div class="text-xl font-bold text-amber-600">{{ $pendingReports }}</div>
                </div>
                <span class="text-2xl group-hover:scale-110 transition-transform">⚠️</span>
            </div>
        </a>

        {{-- Sản phẩm chờ duyệt --}}
        <a href="{{ route('admin.products.index', ['status' => 'pending']) }}" 
           class="bg-white rounded-xl border border-gray-100 p-4 hover:shadow-lg hover:border-orange-300 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">Sản phẩm chờ duyệt</div>
                    <div class="text-xl font-bold text-orange-600">{{ $pendingProducts }}</div>
                </div>
                <span class="text-2xl group-hover:scale-110 transition-transform">⏳</span>
            </div>
        </a>
    </div>

    {{-- Đơn hàng gần đây + Người dùng mới --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <div class="text-sm font-semibold text-gray-700">Đơn hàng gần đây</div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-orange-500 hover:text-orange-600">
                    Xem tất cả →
                </a>
            </div>
            @forelse($recentOrders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" 
                   class="flex items-center justify-between py-2 border-b border-gray-50 hover:bg-gray-50 px-2 rounded-lg transition-colors">
                    <div>
                        <div class="text-sm font-medium">{{ $order->order_code }}</div>
                        <div class="text-xs text-gray-400">{{ $order->buyer->username ?? '—' }} · {{ $order->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-red-600">{{ number_format($order->total_amount) }}đ</div>
                        <span class="text-xs text-gray-400">{{ $order->status }}</span>
                    </div>
                </a>
            @empty
                <div class="text-center text-gray-500 py-8">Không có đơn hàng nào.</div>
            @endforelse
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <div class="text-sm font-semibold text-gray-700">Người dùng mới</div>
                <a href="{{ route('admin.users.index') }}" class="text-xs text-orange-500 hover:text-orange-600">
                    Xem tất cả →
                </a>
            </div>
            @forelse($recentUsers as $user)
                <a href="{{ route('admin.users.edit', $user) }}" 
                   class="flex items-center gap-3 py-2 border-b border-gray-50 hover:bg-gray-50 px-2 rounded-lg transition-colors">
                    <div class="w-8 h-8 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr($user->username ?? 'U', 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-medium">{{ $user->username }}</div>
                        <div class="text-xs text-gray-400">{{ $user->email }}</div>
                    </div>
                    <span class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <div class="text-center text-gray-500 py-8">Không có người dùng mới.</div>
            @endforelse
        </div>
    </div>

    {{-- Sản phẩm mới nhất --}}
    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <div class="text-sm font-semibold text-gray-700">Sản phẩm mới nhất</div>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-orange-500 hover:text-orange-600">
                Xem tất cả →
            </a>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 text-xs bg-gray-50">
                    <th class="px-5 py-2 font-medium">Sản phẩm</th>
                    <th class="px-5 py-2 font-medium">Người bán</th>
                    <th class="px-5 py-2 font-medium">Giá</th>
                    <th class="px-5 py-2 font-medium">Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentProducts as $product)
                    <tr class="border-t border-gray-50 hover:bg-gray-50 cursor-pointer" onclick="window.location='{{ route('admin.products.show', $product) }}'">
                        <td class="px-5 py-3 text-gray-800">{{ $product->title }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $product->seller->username ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ number_format($product->price) }}đ</td>
                        <td class="px-5 py-3">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">
                                {{ $product->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-16 text-center text-gray-500">Không có sản phẩm nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection