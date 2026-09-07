@extends('layouts.admin')
@section('title', 'Quản lý cửa hàng')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">🏪 Quản lý cửa hàng</h1>
            <p class="text-sm text-gray-500 mt-1">Quản lý tất cả cửa hàng trên hệ thống</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
            <span>✅</span> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
            <span>⚠️</span> {{ session('error') }}
        </div>
    @endif

    @if($stores->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 py-20 text-center">
            <div class="text-6xl mb-4">🏪</div>
            <p class="text-gray-500">Chưa có cửa hàng nào</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Cửa hàng</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Chủ sở hữu</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Sản phẩm</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Đánh giá</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($stores as $store)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-600">#{{ $store->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center overflow-hidden">
                                            @if($store->logo)
                                                <img src="{{ asset('storage/' . $store->logo) }}" 
                                                     alt="{{ $store->name }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <span class="text-xl">🏪</span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-800">{{ $store->name }}</div>
                                            <div class="text-xs text-gray-400">{{ $store->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $store->user->username ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-medium text-gray-800">{{ $store->total_products ?? 0 }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-600">
                                        ⭐ {{ number_format($store->rating_avg ?? 0, 1) }}
                                        <span class="text-xs text-gray-400">({{ $store->rating_count ?? 0 }})</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($store->status === 'active')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                            Hoạt động
                                        </span>
                                    @elseif($store->status === 'suspended')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                            Tạm khóa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            {{ $store->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.stores.show', $store) }}" 
                                           class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                            👁️ Xem
                                        </a>
                                        
                                        @if($store->status === 'active')
                                            <form action="{{ route('admin.stores.suspend', $store) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">
                                                    🔒 Khóa
                                                </button>
                                            </form>
                                        @elseif($store->status === 'suspended')
                                            <form action="{{ route('admin.stores.activate', $store) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="text-sm text-green-600 hover:text-green-800 font-medium">
                                                    🔓 Mở khóa
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-6">{{ $stores->links() }}</div>
    @endif
</div>
@endsection