@extends('layouts.admin')
@section('title', 'Chi tiết báo cáo')

@section('content')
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

    $statusConfig = [
        'pending'   => ['label' => 'Chờ xử lý',    'color' => 'bg-amber-50 text-amber-700 border-amber-200',    'dot' => 'bg-amber-500'],
        'reviewing' => ['label' => 'Đang xem xét', 'color' => 'bg-blue-50 text-blue-700 border-blue-200',       'dot' => 'bg-blue-500'],
        'resolved'  => ['label' => 'Đã xử lý',     'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200','dot' => 'bg-emerald-500'],
        'rejected'  => ['label' => 'Đã từ chối',   'color' => 'bg-gray-50 text-gray-600 border-gray-200',       'dot' => 'bg-gray-400'],
    ];
    $status = $statusConfig[$report->status] ?? ['label' => $report->status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'];
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.reports.index') }}"
               class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-xl font-bold text-gray-800">Chi tiết báo cáo</h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Mã báo cáo: <strong class="text-gray-700">#{{ $report->id }}</strong>
                </p>
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border {{ $status['color'] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
            {{ $status['label'] }}
        </span>
    </div>

    {{-- Success --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Main Info --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Left: Reporter --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800">Người báo cáo</h2>
            </div>

            <div class="p-5">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-lg shrink-0 overflow-hidden">
                        @if($report->reporter && $report->reporter->avatar)
                            <img src="{{ asset('storage/' . $report->reporter->avatar) }}"
                                 alt="{{ $report->reporter->username }}"
                                 class="w-full h-full object-cover">
                        @else
                            {{ mb_strtoupper(mb_substr($report->reporter->username ?? 'U', 0, 1)) }}
                        @endif
                    </div>
                    <div class="min-w-0">
                        <a href="{{ route('admin.users.show', $report->reporter->id ?? 0) }}"
                           class="text-sm font-bold text-gray-800 hover:text-orange-600 transition-colors">
                            {{ $report->reporter->username ?? 'Không rõ' }}
                        </a>
                        <div class="text-xs text-gray-500">{{ $report->reporter->email ?? '' }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            Báo cáo lúc: {{ $report->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Target --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800">Đối tượng bị báo cáo</h2>
            </div>

            <div class="p-5">
                @if($report->reportedUser)
                    <div class="flex items-center gap-3">
                        <div class="w-14 h-14 rounded-full bg-red-100 text-red-600 flex items-center justify-center font-bold text-lg shrink-0 overflow-hidden">
                            @if($report->reportedUser->avatar)
                                <img src="{{ asset('storage/' . $report->reportedUser->avatar) }}"
                                     alt="{{ $report->reportedUser->username }}"
                                     class="w-full h-full object-cover">
                            @else
                                {{ mb_strtoupper(mb_substr($report->reportedUser->username ?? 'U', 0, 1)) }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs text-red-600 font-semibold uppercase">Người dùng</div>
                            <a href="{{ route('admin.users.show', $report->reportedUser->id) }}"
                               class="text-sm font-bold text-gray-800 hover:text-orange-600 transition-colors">
                                {{ $report->reportedUser->username }}
                            </a>
                            <div class="text-xs text-gray-500">{{ $report->reportedUser->email }}</div>
                        </div>
                    </div>
                @elseif($report->product)
                    <div class="flex items-center gap-3">
                        <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($report->product->images->first())
                                <img src="{{ asset('storage/' . $report->product->images->first()->path) }}"
                                     alt="{{ $report->product->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs text-emerald-600 font-semibold uppercase">Sản phẩm</div>
                            <a href="{{ route('admin.products.show', $report->product->id) }}"
                               class="text-sm font-bold text-gray-800 hover:text-orange-600 transition-colors line-clamp-2">
                                {{ $report->product->title }}
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-sm text-gray-400 italic">Không xác định</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Reason + Description --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="text-sm font-bold text-gray-800">Nội dung báo cáo</h2>
        </div>

        <div class="p-5 space-y-4">
            <div>
                <div class="text-xs text-gray-500 mb-1.5">Lý do</div>
                <span class="inline-flex items-center text-xs font-semibold px-3 py-1.5 rounded-full border {{ $reasonColors[$report->reason] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                    {{ $reasonLabels[$report->reason] ?? $report->reason }}
                </span>
            </div>

            @if($report->description)
                <div>
                    <div class="text-xs text-gray-500 mb-1.5">Mô tả chi tiết</div>
                    <div class="text-sm text-gray-700 bg-gray-50 border border-gray-100 rounded-lg p-4 leading-relaxed">
                        {{ $report->description }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Resolution Info (nếu đã xử lý) --}}
    @if(in_array($report->status, ['resolved', 'rejected']) && $report->handled_by)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800">Kết quả xử lý</h2>
            </div>

            <div class="p-5 space-y-3">
                @php
                    $handler = \App\Models\User::find($report->handled_by);
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Người xử lý</div>
                        <div class="text-sm font-medium text-gray-800">{{ $handler->username ?? 'Admin' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Thời gian xử lý</div>
                        <div class="text-sm font-medium text-gray-800">
                            {{ $report->handled_at ? \Carbon\Carbon::parse($report->handled_at)->format('d/m/Y H:i') : '—' }}
                        </div>
                    </div>
                </div>

                @if($report->admin_note)
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Ghi chú của admin</div>
                        <div class="text-sm text-gray-700 bg-emerald-50 border border-emerald-100 rounded-lg p-4">
                            {{ $report->admin_note }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Actions --}}
    @if(in_array($report->status, ['pending', 'reviewing']))
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800">Xử lý báo cáo</h2>
            </div>

            <form action="{{ route('admin.reports.update', $report->id) }}" method="POST" class="p-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="status" class="block text-xs font-medium text-gray-500 mb-1.5">
                        Trạng thái mới <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                        <option value="pending"   @selected($report->status === 'pending')>Chờ xử lý</option>
                        <option value="reviewing" @selected($report->status === 'reviewing')>Đang xem xét</option>
                        <option value="resolved"  @selected($report->status === 'resolved')>Đã xử lý</option>
                        <option value="rejected"  @selected($report->status === 'rejected')>Đã từ chối</option>
                    </select>
                </div>

                <div>
                    <label for="admin_note" class="block text-xs font-medium text-gray-500 mb-1.5">
                        Ghi chú xử lý
                    </label>
                    <textarea id="admin_note" name="admin_note" rows="4"
                              placeholder="Ghi chú kết quả xử lý (không bắt buộc)..."
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 resize-none">{{ old('admin_note', $report->admin_note) }}</textarea>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Lưu kết quả
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                       class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    @endif

    {{-- Back --}}
    <div>
        <a href="{{ route('admin.reports.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Quay lại danh sách
        </a>
    </div>

</div>
@endsection