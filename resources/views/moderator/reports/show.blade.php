@extends('layouts.moderator')
@section('title', 'Chi tiết báo cáo')

@section('content')
@php
    $statusConfig = [
        'pending'   => ['label' => 'Chờ xử lý',    'color' => 'bg-amber-50 text-amber-700 border-amber-200',   'dot' => 'bg-amber-500'],
        'reviewing' => ['label' => 'Đang xem xét', 'color' => 'bg-blue-50 text-blue-700 border-blue-200',     'dot' => 'bg-blue-500'],
        'resolved'  => ['label' => 'Đã xử lý',     'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
        'rejected'  => ['label' => 'Đã từ chối',   'color' => 'bg-gray-50 text-gray-600 border-gray-200',     'dot' => 'bg-gray-400'],
    ];
    $sc = $statusConfig[$report->status] ?? ['label' => $report->status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'];

    $reasonLabels = [
        'spam'                 => 'Spam',
        'fraud'                => 'Lừa đảo',
        'fake_product'         => 'Hàng giả',
        'prohibited_item'      => 'Hàng cấm',
        'inappropriate_content'=> 'Nội dung xấu',
        'other'                => 'Khác',
    ];
    $reason = $reasonLabels[$report->reason] ?? $report->reason;
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('moderator.reports.index') }}"
               class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Báo cáo #{{ $report->id }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    {{ $report->created_at->format('d/m/Y H:i') }}
                    • {{ $report->created_at->diffForHumans() }}
                </p>
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border {{ $sc['color'] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
            {{ $sc['label'] }}
        </span>
    </div>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Nội dung báo cáo --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Thông tin báo cáo --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Nội dung báo cáo
                </h3>

                <div class="space-y-3">
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Lý do</span>
                        <div class="mt-1">
                            <span class="inline-flex items-center text-sm font-semibold text-red-700 bg-red-50 border border-red-200 px-2.5 py-1 rounded-full">
                                {{ $reason }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Mô tả chi tiết</span>
                        <p class="mt-1 text-sm text-gray-700 leading-relaxed bg-gray-50 rounded-lg p-4 border border-gray-100 whitespace-pre-line">{{ $report->description }}</p>
                    </div>
                </div>
            </div>

            {{-- Người báo cáo --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Người báo cáo</h3>

                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-gray-100 overflow-hidden border border-gray-200 shrink-0">
                        @if($report->reporter?->avatar)
                            <img src="{{ asset('storage/' . $report->reporter->avatar) }}"
                                 alt="{{ $report->reporter->username }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-blue-500 text-white font-bold">
                                {{ strtoupper(substr($report->reporter->username ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-gray-800 text-sm">{{ $report->reporter->username ?? '—' }}</p>
                        <p class="text-xs text-gray-500">{{ $report->reporter->email ?? '—' }}</p>
                    </div>
                </div>
            </div>

            {{-- Người bị báo cáo --}}
            @if($report->reportedUser)
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="text-sm font-bold text-gray-800 mb-4">Người bị báo cáo</h3>

                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-gray-100 overflow-hidden border border-gray-200 shrink-0">
                            @if($report->reportedUser->avatar)
                                <img src="{{ asset('storage/' . $report->reportedUser->avatar) }}"
                                     alt="{{ $report->reportedUser->username }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-red-500 text-white font-bold">
                                    {{ strtoupper(substr($report->reportedUser->username, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-gray-800 text-sm">{{ $report->reportedUser->username }}</p>
                            <p class="text-xs text-gray-500">{{ $report->reportedUser->email }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Sản phẩm bị báo cáo --}}
            @if($report->product)
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="text-sm font-bold text-gray-800 mb-4">Sản phẩm bị báo cáo</h3>

                    <a href="{{ route('moderator.products.show', $report->product->id) }}"
                       class="flex items-center gap-3 group">
                        <div class="w-16 h-16 rounded-lg bg-gray-100 overflow-hidden border border-gray-200 shrink-0">
                            @if($report->product->images->first())
                                <img src="{{ asset('storage/' . $report->product->images->first()->path) }}"
                                     alt="{{ $report->product->title }}"
                                     class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-gray-800 text-sm line-clamp-2 group-hover:text-blue-600 transition-colors">
                                {{ $report->product->title }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                #{{ $report->product->id }} •
                                {{ number_format(round($report->product->price), 0, ',', '.') }}đ
                            </p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300 shrink-0 group-hover:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @endif

            {{-- Thông tin xử lý (nếu đã xử lý) --}}
            @if($report->handledBy)
                <div class="bg-gray-50 rounded-xl border border-gray-200 p-5">
                    <h3 class="text-sm font-bold text-gray-800 mb-4">Thông tin xử lý</h3>
                    <div class="space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Người xử lý</span>
                            <span class="font-medium text-gray-800">{{ $report->handledBy->username }}</span>
                        </div>
                        @if($report->handled_at)
                            <div class="flex justify-between">
                                <span class="text-gray-500">Thời gian</span>
                                <span class="font-medium text-gray-800">{{ $report->handled_at->format('d/m/Y H:i') }}</span>
                            </div>
                        @endif
                        @if($report->admin_note)
                            <div>
                                <span class="text-gray-500 block mb-1">Ghi chú</span>
                                <p class="text-gray-800 bg-white rounded-lg p-3 border border-gray-200 whitespace-pre-line">{{ $report->admin_note }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

        {{-- Right: Hành động --}}
        <div class="space-y-4">

            {{-- Quick actions --}}
            @if(in_array($report->status, ['pending', 'reviewing']))
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="text-sm font-bold text-gray-800 mb-3">Hành động nhanh</h3>

                    <div class="space-y-2">
                        @if($report->status === 'pending')
                            <form action="{{ route('moderator.reports.reviewing', $report->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Bắt đầu xem xét
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('moderator.reports.resolve', $report->id) }}" method="POST"
                              onsubmit="return confirm('Đánh dấu báo cáo này là đã xử lý?');">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Đánh dấu đã xử lý
                            </button>
                        </form>

                        <form action="{{ route('moderator.reports.reject', $report->id) }}" method="POST"
                              onsubmit="return confirm('Từ chối báo cáo này?');">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Từ chối báo cáo
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Form cập nhật chi tiết --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-3">Cập nhật chi tiết</h3>

                <form action="{{ route('moderator.reports.update', $report->id) }}" method="POST" class="space-y-3">
                    @csrf @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Trạng thái</label>
                        <select name="status"
                                class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400">
                            <option value="pending"   @selected($report->status === 'pending')>Chờ xử lý</option>
                            <option value="reviewing" @selected($report->status === 'reviewing')>Đang xem xét</option>
                            <option value="resolved"  @selected($report->status === 'resolved')>Đã xử lý</option>
                            <option value="rejected"  @selected($report->status === 'rejected')>Đã từ chối</option>
                        </select>
                        @error('status')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Ghi chú admin</label>
                        <textarea name="admin_note" rows="4"
                                  placeholder="Nhập ghi chú xử lý..."
                                  class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 resize-none">{{ old('admin_note', $report->admin_note) }}</textarea>
                        @error('admin_note')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-gray-800 hover:bg-gray-900 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Lưu cập nhật
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>
@endsection