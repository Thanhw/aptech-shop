@extends('layouts.admin')
@section('title', 'Quản lý người bán')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">👥 Quản lý người bán</h1>
            <p class="text-sm text-gray-500 mt-1">Tất cả người bán trên hệ thống</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Người bán</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Shop</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Sản phẩm</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Đơn hàng</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Đánh giá</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Trạng thái</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sellers as $seller)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-600">#{{ $seller->id }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">
                                        {{ strtoupper(substr($seller->user->username ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-800">{{ $seller->user->username ?? '—' }}</div>
                                        <div class="text-xs text-gray-400">{{ $seller->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $seller->user->store->name ?? $seller->shop_name ?? 'Chưa có shop' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $seller->products_count ?? 0 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $seller->seller_orders_count ?? 0 }}</td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-600">
                                    ⭐ {{ number_format($seller->rating_avg ?? 0, 1) }}
                                    <span class="text-xs text-gray-400">({{ $seller->rating_count ?? 0 }})</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusLabels = [
                                        'pending' => 'Chờ duyệt',
                                        'active' => 'Đang hoạt động',
                                        'suspended' => 'Tạm khóa',
                                        'rejected' => 'Đã từ chối',
                                    ];
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'active' => 'bg-green-100 text-green-700',
                                        'suspended' => 'bg-red-100 text-red-600',
                                        'rejected' => 'bg-gray-100 text-gray-500',
                                    ];
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$seller->seller_status] ?? 'bg-gray-100' }}">
                                    {{ $statusLabels[$seller->seller_status] ?? $seller->seller_status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.sellers.show', $seller) }}" class="text-sm text-blue-600">Chi tiết</a>
                                    
                                    @if($seller->seller_status === 'pending')
                                        <form action="{{ route('admin.sellers.approve', $seller) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="text-sm text-green-600">Duyệt</button>
                                        </form>
                                        <form action="{{ route('admin.sellers.reject', $seller) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="text-sm text-red-500">Từ chối</button>
                                        </form>
                                    @endif
                                    
                                    @if($seller->seller_status === 'active')
                                        <form action="{{ route('admin.sellers.suspend', $seller) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="text-sm text-red-500">Khóa</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center text-gray-500">Không có người bán nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-6">{{ $sellers->links() }}</div>
</div>
@endsection