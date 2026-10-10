@extends('layouts.moderator')
@section('title', 'Duyệt người bán')

@section('content')
@php
$statusBadge = [
'pending' => ['label' => 'Chờ duyệt', 'color' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500'],
'active' => ['label' => 'Đang hoạt động', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
'suspended' => ['label' => 'Tạm khóa', 'color' => 'bg-red-50 text-red-600 border-red-200', 'dot' => 'bg-red-500'],
'rejected' => ['label' => 'Đã từ chối', 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'],
];
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-bold text-gray-800">Duyệt người bán</h1>
        <p class="text-xs text-gray-500 mt-0.5">Xét duyệt đăng ký mở cửa hàng của người bán</p>
    </div>

    {{-- Stats --}}
    @php
    $stats = [
    'pending' => \App\Models\SellerProfile::where('seller_status', 'pending')->count(),
    'active' => \App\Models\SellerProfile::where('seller_status', 'active')->count(),
    'suspended' => \App\Models\SellerProfile::where('seller_status', 'suspended')->count(),
    'all' => \App\Models\SellerProfile::count(),
    ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('moderator.sellers.index', ['status' => 'all']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'all' ? 'border-blue-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Tất cả</div>
                    <div class="text-lg font-bold text-blue-600">{{ number_format($stats['all']) }}</div>
                </div>
            </div>
        </a>

        <a href="{{ route('moderator.sellers.index', ['status' => 'pending']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'pending' ? 'border-amber-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Chờ duyệt</div>
                    <div class="text-lg font-bold text-amber-600">{{ number_format($stats['pending']) }}</div>
                </div>
            </div>
        </a>

        <a href="{{ route('moderator.sellers.index', ['status' => 'active']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'active' ? 'border-emerald-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đang hoạt động</div>
                    <div class="text-lg font-bold text-emerald-600">{{ number_format($stats['active']) }}</div>
                </div>
            </div>
        </a>

        <a href="{{ route('moderator.sellers.index', ['status' => 'suspended']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'suspended' ? 'border-red-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Tạm khóa</div>
                    <div class="text-lg font-bold text-red-600">{{ number_format($stats['suspended']) }}</div>
                </div>
            </div>
        </a>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('moderator.sellers.index') }}" class="flex flex-wrap gap-3 items-end">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="flex-1 min-w-[240px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Tìm kiếm</label>
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search"
                        value="{{ request('search') }}"
                        placeholder="Tìm tên shop hoặc username..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Lọc
                </button>
                @if(request('search'))
                <a href="{{ route('moderator.sellers.index', ['status' => $status]) }}"
                    class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Xóa lọc
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- List --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if($sellers->isEmpty())
        <div class="py-20 text-center">
            <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-gray-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <p class="text-gray-600 font-medium">Không có người bán nào</p>
            <p class="text-sm text-gray-400 mt-1">Không có người bán ở trạng thái này</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Cửa hàng</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Liên hệ</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Đánh giá</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Doanh số</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Trạng thái</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wide">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($sellers as $seller)
                    @php
                    $sc = $statusBadge[$seller->seller_status] ?? ['label' => $seller->seller_status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'];
                    @endphp

                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center overflow-hidden shrink-0 border border-gray-200">
                                    @if($seller->avatar)
                                    <img src="{{ asset('storage/' . $seller->avatar) }}"
                                        alt="{{ $seller->shop_name }}"
                                        class="w-full h-full object-cover">
                                    @else
                                    <span class="text-gray-500 font-bold">
                                        {{ strtoupper(substr($seller->shop_name, 0, 1)) }}
                                    </span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('moderator.sellers.show', $seller->id) }}"
                                        class="text-sm font-semibold text-gray-800 hover:text-blue-600 transition-colors line-clamp-1">
                                        {{ $seller->shop_name }}
                                    </a>
                                    <div class="text-xs text-gray-400 mt-0.5">
                                        {{ $seller->user->username ?? '—' }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-3">
                            <div class="text-xs text-gray-700">{{ $seller->user->email ?? '—' }}</div>
                            <div class="text-xs text-gray-400">{{ $seller->user->phone ?? '—' }}</div>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                                </svg>
                                <span class="text-sm font-semibold text-gray-700">
                                    {{ number_format($seller->rating_avg ?? 0, 1) }}
                                </span>
                                <span class="text-xs text-gray-400">
                                    ({{ number_format($seller->rating_count ?? 0) }})
                                </span>
                            </div>
                        </td>

                        <td class="px-4 py-3">
                            <span class="text-sm text-gray-700">{{ number_format($seller->total_sales ?? 0) }}</span>
                        </td>

                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full border {{ $sc['color'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
                                {{ $sc['label'] }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1">
                                {{-- View --}}
                                <a href="{{ route('moderator.sellers.show', $seller->id) }}"
                                    class="w-8 h-8 rounded-lg hover:bg-blue-50 flex items-center justify-center text-gray-400 hover:text-blue-600 transition-colors"
                                    title="Xem chi tiết">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                @if($seller->seller_status === 'pending')
                                <form action="{{ route('moderator.sellers.approve', $seller->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Duyệt người bán này?');">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-lg hover:bg-emerald-50 flex items-center justify-center text-gray-400 hover:text-emerald-600 transition-colors"
                                        title="Duyệt">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </form>
                                <form action="{{ route('moderator.sellers.reject', $seller->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Từ chối người bán này?');">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors"
                                        title="Từ chối">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>
                                @endif

                                {{-- Tạm khóa (nếu active) --}}
                                @if($seller->seller_status === 'active')
                                <form action="{{ route('moderator.sellers.suspend', $seller->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Tạm khóa người bán này? Toàn bộ sản phẩm đang bán sẽ bị ẩn.');">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors"
                                        title="Tạm khóa">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                    </button>
                                </form>
                                @endif

                                {{-- Mở khóa (nếu suspended) --}}
                                @if($seller->seller_status === 'suspended')
                                <form action="{{ route('moderator.sellers.unsuspend', $seller->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Mở khóa người bán này?');">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-lg hover:bg-emerald-50 flex items-center justify-center text-gray-400 hover:text-emerald-600 transition-colors"
                                        title="Mở khóa">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                        </svg>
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

        @if($sellers->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
            {{ $sellers->appends(request()->query())->links() }}
        </div>
        @endif
        @endif
    </div>

</div>
@endsection