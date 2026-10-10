@extends('layouts.moderator')
@section('title', 'Báo cáo vi phạm')

@section('content')
@php
    $tabs = [
        'pending'   => ['label' => 'Chờ xử lý'],
        'reviewing' => ['label' => 'Đang xem xét'],
        'resolved'  => ['label' => 'Đã xử lý'],
        'rejected'  => ['label' => 'Đã từ chối'],
        'all'       => ['label' => 'Tất cả'],
    ];

    $statusBadge = [
        'pending'   => ['label' => 'Chờ xử lý',    'color' => 'bg-amber-50 text-amber-700 border-amber-200',   'dot' => 'bg-amber-500'],
        'reviewing' => ['label' => 'Đang xem xét', 'color' => 'bg-blue-50 text-blue-700 border-blue-200',     'dot' => 'bg-blue-500'],
        'resolved'  => ['label' => 'Đã xử lý',     'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
        'rejected'  => ['label' => 'Đã từ chối',   'color' => 'bg-gray-50 text-gray-600 border-gray-200',     'dot' => 'bg-gray-400'],
    ];

    $reasonLabels = [
        'spam'                 => 'Spam',
        'fraud'                => 'Lừa đảo',
        'fake_product'         => 'Hàng giả',
        'prohibited_item'      => 'Hàng cấm',
        'inappropriate_content'=> 'Nội dung xấu',
        'other'                => 'Khác',
    ];
@endphp

<div class="space-y-5">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-bold text-gray-800">Báo cáo vi phạm</h1>
        <p class="text-sm text-gray-500 mt-0.5">Xử lý các báo cáo từ người dùng</p>
    </div>

    {{-- Filter tabs --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <div class="flex flex-wrap items-center gap-2">
            @foreach($tabs as $key => $tab)
                @php $isActive = ($status ?? 'pending') === $key; @endphp
                <a href="{{ route('moderator.reports.index', ['status' => $key]) }}"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-lg border transition-colors
                          {{ $isActive
                              ? 'bg-blue-500 text-white border-blue-500 shadow-sm'
                              : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Report list --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if($reports->isEmpty())
            <div class="py-16 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14 text-gray-200 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-sm text-gray-500 font-medium">Không có báo cáo nào</p>
                <p class="text-xs text-gray-400 mt-1">Thử đổi bộ lọc</p>
            </div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach($reports as $report)
                    @php
                        $sc = $statusBadge[$report->status] ?? ['label' => $report->status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'];
                        $reason = $reasonLabels[$report->reason] ?? $report->reason;
                    @endphp
                    <a href="{{ route('moderator.reports.show', $report->id) }}"
                       class="block p-4 hover:bg-gray-50/60 transition-colors">
                        <div class="flex items-start gap-3">
                            {{-- Icon --}}
                            <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>

                            {{-- Content --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs font-bold text-gray-500">#{{ $report->id }}</span>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full border {{ $sc['color'] }}">
                                        <span class="w-1 h-1 rounded-full {{ $sc['dot'] }}"></span>
                                        {{ $sc['label'] }}
                                    </span>
                                    <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-0.5 rounded">
                                        {{ $reason }}
                                    </span>
                                </div>

                                <p class="text-sm text-gray-800 font-medium mt-1.5 line-clamp-2">
                                    {{ $report->description }}
                                </p>

                                <div class="flex items-center gap-3 mt-2 text-xs text-gray-500 flex-wrap">
                                    <span>
                                        <strong class="text-gray-700">Người báo cáo:</strong>
                                        {{ $report->reporter->username ?? '—' }}
                                    </span>
                                    @if($report->reportedUser)
                                        <span>
                                            <strong class="text-gray-700">Bị báo cáo:</strong>
                                            {{ $report->reportedUser->username }}
                                        </span>
                                    @endif
                                    @if($report->product)
                                        <span class="truncate">
                                            <strong class="text-gray-700">Sản phẩm:</strong>
                                            {{ Str::limit($report->product->title, 40) }}
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-gray-400 mt-1.5">
                                    {{ $report->created_at->diffForHumans() }}
                                    • {{ $report->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            {{-- Arrow --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300 shrink-0 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Pagination --}}
    @if($reports->hasPages())
        <div class="flex justify-center">
            {{ $reports->links() }}
        </div>
    @endif

    @if($reports->total() > 0)
        <p class="text-xs text-gray-400 text-center">
            Hiển thị <strong class="text-gray-600">{{ $reports->firstItem() }}</strong>
            – <strong class="text-gray-600">{{ $reports->lastItem() }}</strong>
            trong <strong class="text-gray-600">{{ $reports->total() }}</strong> báo cáo
        </p>
    @endif

</div>
@endsection