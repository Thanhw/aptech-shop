@extends('layouts.admin')
@section('title', 'Quản lý báo cáo')

@section('content')
<div class="space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Quản lý báo cáo</h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Tổng <strong class="text-gray-700">{{ $reports->total() }}</strong> báo cáo trên hệ thống
            </p>
        </div>
    </div>

    {{-- ==================== STATS ==================== --}}
    @php
        $stats = [
            'pending'   => \App\Models\Report::where('status', 'pending')->count(),
            'reviewing' => \App\Models\Report::where('status', 'reviewing')->count(),
            'resolved'  => \App\Models\Report::where('status', 'resolved')->count(),
            'rejected'  => \App\Models\Report::where('status', 'rejected')->count(),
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
                    <div class="text-xs text-gray-500">Chờ xử lý</div>
                    <div class="text-lg font-bold text-amber-600">{{ number_format($stats['pending']) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đang xem xét</div>
                    <div class="text-lg font-bold text-blue-600">{{ number_format($stats['reviewing']) }}</div>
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
                    <div class="text-xs text-gray-500">Đã xử lý</div>
                    <div class="text-lg font-bold text-emerald-600">{{ number_format($stats['resolved']) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đã từ chối</div>
                    <div class="text-lg font-bold text-gray-600">{{ number_format($stats['rejected']) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== FILTER ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[240px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Tìm kiếm</label>
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search"
                           value="{{ request('search') }}"
                           placeholder="Tìm người báo cáo..."
                           class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                </div>
            </div>

            <div class="min-w-[180px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Loại đối tượng</label>
                <select name="type" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                    <option value="">Tất cả</option>
                    <option value="user"    {{ request('type') === 'user'    ? 'selected' : '' }}>Người dùng</option>
                    <option value="product" {{ request('type') === 'product' ? 'selected' : '' }}>Sản phẩm</option>
                </select>
            </div>

            <div class="min-w-[180px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Trạng thái</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="reviewing" {{ request('status') === 'reviewing' ? 'selected' : '' }}>Đang xem xét</option>
                    <option value="resolved"  {{ request('status') === 'resolved'  ? 'selected' : '' }}>Đã xử lý</option>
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
                @if(request()->hasAny(['search', 'status', 'type']))
                    <a href="{{ route('admin.reports.index') }}"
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
    @if($reports->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 py-20 text-center">
            <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-gray-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                </svg>
            </div>
            <p class="text-gray-600 font-medium">Không có báo cáo nào</p>
            <p class="text-sm text-gray-400 mt-1">Báo cáo sẽ xuất hiện khi người dùng gửi</p>
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Người báo cáo</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Lý do</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Đối tượng</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Ngày gửi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Trạng thái</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wide">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($reports as $report)
                            @php
                                $reasonLabels = [
                                    'spam'                  => 'Spam',
                                    'fraud'                 => 'Lừa đảo',
                                    'fake_product'          => 'Hàng giả',
                                    'prohibited_item'       => 'Hàng cấm',
                                    'inappropriate_content' => 'Nội dung không phù hợp',
                                    'other'                 => 'Khác',
                                ];
                                $reasonColors = [
                                    'spam'                  => 'bg-gray-50 text-gray-700 border-gray-200',
                                    'fraud'                 => 'bg-red-50 text-red-700 border-red-200',
                                    'fake_product'          => 'bg-orange-50 text-orange-700 border-orange-200',
                                    'prohibited_item'       => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'inappropriate_content' => 'bg-pink-50 text-pink-700 border-pink-200',
                                    'other'                 => 'bg-gray-50 text-gray-600 border-gray-200',
                                ];

                                $statusLabels = [
                                    'pending'   => 'Chờ xử lý',
                                    'reviewing' => 'Đang xem xét',
                                    'resolved'  => 'Đã xử lý',
                                    'rejected'  => 'Đã từ chối',
                                ];
                                $statusColors = [
                                    'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'reviewing' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'resolved'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'rejected'  => 'bg-gray-50 text-gray-600 border-gray-200',
                                ];
                            @endphp

                            <tr class="hover:bg-gray-50 transition-colors">
                                {{-- Reporter --}}
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden">
                                            @if($report->reporter && $report->reporter->avatar)
                                                <img src="{{ asset('storage/' . $report->reporter->avatar) }}"
                                                     alt="{{ $report->reporter->username }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                {{ mb_strtoupper(mb_substr($report->reporter->username ?? 'U', 0, 1)) }}
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-sm font-medium text-gray-800 truncate">{{ $report->reporter->username ?? '—' }}</div>
                                            <div class="text-xs text-gray-400 truncate">{{ $report->reporter->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Reason --}}
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $reasonColors[$report->reason] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                        {{ $reasonLabels[$report->reason] ?? $report->reason }}
                                    </span>
                                </td>

                                {{-- Target --}}
                                <td class="px-4 py-3">
                                    @if($report->reportedUser)
                                        <div class="flex items-center gap-1.5 text-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <span class="text-gray-700 truncate">{{ $report->reportedUser->username }}</span>
                                        </div>
                                    @elseif($report->product)
                                        <div class="flex items-center gap-1.5 text-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                            <span class="text-gray-700 truncate">{{ $report->product->title }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">—</span>
                                    @endif
                                </td>

                                {{-- Date --}}
                                <td class="px-4 py-3">
                                    <div class="text-xs text-gray-600">{{ $report->created_at->format('d/m/Y') }}</div>
                                    <div class="text-[10px] text-gray-400">{{ $report->created_at->format('H:i') }}</div>
                                </td>

                                {{-- Status --}}
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $statusColors[$report->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                        {{ $statusLabels[$report->status] ?? $report->status }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.reports.show', $report->id) }}"
                                       class="inline-flex items-center gap-1 text-xs font-medium text-white bg-blue-500 hover:bg-blue-600 px-3 py-2 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Xem
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($reports->hasPages())
                <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                    {{ $reports->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    @endif

</div>
@endsection