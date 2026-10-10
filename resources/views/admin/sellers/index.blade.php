@extends('layouts.admin')
@section('title', 'Quản lý người bán')

@section('content')
<div class="space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Quản lý người bán</h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Tổng <strong class="text-gray-700">{{ $sellers->total() }}</strong> người bán trên hệ thống
            </p>
        </div>
    </div>

    {{-- ==================== STATS ==================== --}}
    @php
        $stats = [
            'total'     => \App\Models\SellerProfile::count(),
            'pending'   => \App\Models\SellerProfile::where('seller_status', 'pending')->count(),
            'active'    => \App\Models\SellerProfile::where('seller_status', 'active')->count(),
            'suspended' => \App\Models\SellerProfile::where('seller_status', 'suspended')->count(),
        ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Tổng người bán</div>
                    <div class="text-lg font-bold text-gray-800">{{ number_format($stats['total']) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Chờ duyệt</div>
                    <div class="text-lg font-bold text-amber-600">{{ number_format($stats['pending']) }}</div>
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
                    <div class="text-xs text-gray-500">Đang hoạt động</div>
                    <div class="text-lg font-bold text-emerald-600">{{ number_format($stats['active']) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Tạm khóa</div>
                    <div class="text-lg font-bold text-red-600">{{ number_format($stats['suspended']) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== FILTER ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('admin.sellers.index') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[240px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Tìm kiếm</label>
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search"
                           value="{{ request('search') }}"
                           placeholder="Tìm tên shop, username..."
                           class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                </div>
            </div>

            <div class="min-w-[180px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Trạng thái</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>Hoạt động</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Tạm khóa</option>
                    <option value="rejected"  {{ request('status') === 'rejected'  ? 'selected' : '' }}>Đã từ chối</option>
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
                    <a href="{{ route('admin.sellers.index') }}"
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
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Người bán</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Shop</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Sản phẩm</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Đơn hàng</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Đánh giá</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Trạng thái</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wide">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sellers as $seller)
                        @php
                            $statusLabels = [
                                'pending'   => 'Chờ duyệt',
                                'active'    => 'Hoạt động',
                                'suspended' => 'Tạm khóa',
                                'rejected'  => 'Đã từ chối',
                            ];
                            $statusColors = [
                                'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                'active'    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'suspended' => 'bg-red-50 text-red-600 border-red-200',
                                'rejected'  => 'bg-gray-50 text-gray-600 border-gray-200',
                            ];
                        @endphp

                        <tr class="hover:bg-gray-50 transition-colors">
                            {{-- Seller --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0 overflow-hidden">
                                        @if($seller->user && $seller->user->avatar)
                                            <img src="{{ asset('storage/' . $seller->user->avatar) }}"
                                                 alt="{{ $seller->user->username }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            {{ mb_strtoupper(mb_substr($seller->user->username ?? 'U', 0, 1)) }}
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-gray-800 truncate">{{ $seller->user->username ?? '—' }}</div>
                                        <div class="text-xs text-gray-400 truncate">{{ $seller->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Shop --}}
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-700">{{ $seller->shop_name ?? '—' }}</div>
                                @if($seller->user && $seller->user->store)
                                    <div class="text-xs text-gray-400 truncate">{{ $seller->user->store->name }}</div>
                                @endif
                            </td>

                            {{-- Products --}}
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ number_format($seller->products_count ?? 0) }}
                                </span>
                            </td>

                            {{-- Orders --}}
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    {{ number_format($seller->seller_orders_count ?? 0) }}
                                </span>
                            </td>

                            {{-- Rating --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z"/>
                                    </svg>
                                    <span class="text-sm font-semibold text-gray-800">{{ number_format($seller->rating_avg ?? 0, 1) }}</span>
                                    <span class="text-xs text-gray-400">({{ $seller->rating_count ?? 0 }})</span>
                                </div>
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $statusColors[$seller->seller_status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                    {{ $statusLabels[$seller->seller_status] ?? $seller->seller_status }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.sellers.show', $seller->id) }}"
                                       class="w-8 h-8 rounded-lg hover:bg-blue-50 flex items-center justify-center text-gray-400 hover:text-blue-600 transition-colors"
                                       title="Xem chi tiết">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    @if($seller->seller_status === 'pending')
                                        <form action="{{ route('admin.sellers.approve', $seller->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Duyệt người bán này?');">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-8 h-8 rounded-lg hover:bg-emerald-50 flex items-center justify-center text-gray-400 hover:text-emerald-600 transition-colors"
                                                    title="Duyệt">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.sellers.reject', $seller->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Từ chối người bán này?');">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors"
                                                    title="Từ chối">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    @if($seller->seller_status === 'active')
                                        <form action="{{ route('admin.sellers.suspend', $seller->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Tạm khóa người bán này?');">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors"
                                                    title="Tạm khóa">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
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
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium">Không có người bán nào</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sellers->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                {{ $sellers->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

</div>
@endsection