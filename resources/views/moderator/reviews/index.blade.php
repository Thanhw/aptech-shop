@extends('layouts.moderator')
@section('title', 'Duyệt đánh giá')

@section('content')
@php
$tabs = [
'published' => ['label' => 'Đang hiển thị'],
'hidden' => ['label' => 'Đã ẩn'],
'trashed' => ['label' => 'Đã xóa'],
'all' => ['label' => 'Tất cả'],
];
$statusBadge = [
'published' => ['label' => 'Đang hiển thị', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
'hidden' => ['label' => 'Đã ẩn', 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'],
// fallback 'pending' nếu có data cũ chưa migrate
'pending' => ['label' => 'Chờ duyệt', 'color' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500'],
];
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-bold text-gray-800">Duyệt đánh giá</h1>
        <p class="text-xs text-gray-500 mt-0.5">Kiểm duyệt đánh giá của người mua trước khi hiển thị</p>
    </div>

    {{-- Stats --}}
    @php
    $stats = [
    'published' => \App\Models\Review::where('status', 'published')->count(),
    'hidden' => \App\Models\Review::where('status', 'hidden')->count(),
    'trashed' => \App\Models\Review::onlyTrashed()->count(),
    'all' => \App\Models\Review::count(),
    ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Tất cả --}}
        <a href="{{ route('moderator.reviews.index', ['status' => 'all']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'all' ? 'border-blue-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Tất cả</div>
                    <div class="text-lg font-bold text-blue-600">{{ number_format($stats['all']) }}</div>
                </div>
            </div>
        </a>

        {{-- Đang hiển thị --}}
        <a href="{{ route('moderator.reviews.index', ['status' => 'published']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'published' ? 'border-emerald-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đang hiển thị</div>
                    <div class="text-lg font-bold text-emerald-600">{{ number_format($stats['published']) }}</div>
                </div>
            </div>
        </a>

        {{-- Đã ẩn --}}
        <a href="{{ route('moderator.reviews.index', ['status' => 'hidden']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'hidden' ? 'border-gray-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đã ẩn</div>
                    <div class="text-lg font-bold text-gray-600">{{ number_format($stats['hidden']) }}</div>
                </div>
            </div>
        </a>

        {{-- Đã xóa --}}
        <a href="{{ route('moderator.reviews.index', ['status' => 'trashed']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'trashed' ? 'border-red-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đã xóa</div>
                    <div class="text-lg font-bold text-red-600">{{ number_format($stats['trashed']) }}</div>
                </div>
            </div>
        </a>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('moderator.reviews.index') }}" class="flex flex-wrap gap-3 items-end">
            <input type="hidden" name="status" value="{{ $status ?? 'pending' }}">

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Số sao</label>
                <select name="rating"
                    class="min-w-[140px] text-sm border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">Tất cả sao</option>
                    @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected(request('rating')==$i)>
                        {{ str_repeat('⭐', $i) }} ({{ $i }} sao)
                    </option>
                    @endfor
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Lọc
                </button>
                @if(request()->hasAny(['rating']))
                <a href="{{ route('moderator.reviews.index', ['status' => $status ?? 'pending']) }}"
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
        @if($reviews->isEmpty())
        <div class="py-20 text-center">
            <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-gray-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                </svg>
            </div>
            <p class="text-gray-600 font-medium">Không có đánh giá nào</p>
            <p class="text-sm text-gray-400 mt-1">Thử đổi bộ lọc hoặc trạng thái</p>
        </div>
        @else
        <div class="divide-y divide-gray-100">
            @foreach($reviews as $review)
            @php
            $sc = $review->trashed() ? ['label' => 'Đã xóa', 'color' => 'bg-red-50 text-red-600 border-red-200', 'dot' => 'bg-red-500'] : ($statusBadge[$review->status] ?? ['label' => $review->status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400']);            @endphp
            @endphp
            <div class="p-4 hover:bg-gray-50/60 transition-colors">
                <div class="flex items-start gap-4">

                    {{-- Avatar --}}
                    <div class="w-11 h-11 rounded-full bg-gray-100 overflow-hidden border border-gray-200 shrink-0">
                        @if($review->user?->avatar)
                        <img src="{{ asset('storage/' . $review->user->avatar) }}"
                            alt="{{ $review->user->username }}"
                            class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-blue-500 text-white font-bold text-sm">
                            {{ strtoupper(substr($review->user->username ?? 'U', 0, 1)) }}
                        </div>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">

                        {{-- Top row: user + status --}}
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-gray-800 text-sm">
                                {{ $review->user->username ?? '—' }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full border {{ $sc['color'] }}">
                                <span class="w-1 h-1 rounded-full {{ $sc['dot'] }}"></span>
                                {{ $sc['label'] }}
                            </span>
                            <span class="text-xs text-gray-400">
                                {{ $review->created_at->diffForHumans() }}
                            </span>
                        </div>

                        {{-- Stars --}}
                        <div class="flex items-center gap-1 mt-1">
                            @for($i = 1; $i <= 5; $i++)
                                <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}"
                                viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                                </svg>
                                @endfor
                                <span class="text-xs text-gray-500 ml-1">{{ $review->rating }}/5</span>
                        </div>

                        {{-- Comment --}}
                        @if($review->comment)
                        <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                            {{ $review->comment }}
                        </p>
                        @else
                        <p class="text-sm text-gray-400 italic mt-2">Không có nội dung</p>
                        @endif

                        {{-- Product link --}}
                        @if($review->product)
                        <a href="{{ route('moderator.products.show', $review->product->id) }}"
                            class="inline-flex items-center gap-2 mt-2 text-xs text-gray-500 hover:text-blue-600 transition-colors group">
                            <div class="w-8 h-8 rounded bg-gray-100 overflow-hidden border border-gray-200 shrink-0">
                                @if($review->product->images->first())
                                <img src="{{ asset('storage/' . $review->product->images->first()->path) }}"
                                    alt="{{ $review->product->title }}"
                                    class="w-full h-full object-cover">
                                @endif
                            </div>
                            <span class="truncate max-w-[300px] group-hover:underline">
                                {{ $review->product->title }}
                            </span>
                        </a>
                        @endif

                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col gap-1.5 shrink-0">
                        @if($review->trashed())
                        {{-- Khôi phục --}}
                        <form action="{{ route('moderator.reviews.restore', $review->id) }}" method="POST"
                            onsubmit="return confirm('Khôi phục đánh giá này?');">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg transition-colors shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Khôi phục
                            </button>
                        </form>

                        {{-- Xóa vĩnh viễn --}}
                        <form action="{{ route('moderator.reviews.forceDelete', $review->id) }}" method="POST"
                            onsubmit="return confirm('XÓA VĨNH VIỄN đánh giá này? Không thể hoàn tác!');">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-1.5 text-xs font-semibold bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg transition-colors shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Xóa vĩnh viễn
                            </button>
                        </form>
                        @else
                        {{-- Ẩn (nếu đang published) --}}
                        @if($review->status === 'published')
                        <form action="{{ route('moderator.reviews.hide', $review->id) }}" method="POST"
                            onsubmit="return confirm('Ẩn đánh giá này?');">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-3 py-1.5 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                                Ẩn
                            </button>
                        </form>
                        @endif

                        {{-- Mở lại (nếu đang hidden) --}}
                        @if($review->status === 'hidden')
                        <form action="{{ route('moderator.reviews.publish', $review->id) }}" method="POST"
                            onsubmit="return confirm('Mở lại đánh giá này?');">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg transition-colors shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Mở lại
                            </button>
                        </form>
                        @endif

                        {{-- Xóa (chuyển vào thùng rác - soft delete) --}}
                        <form action="{{ route('moderator.reviews.destroy', $review->id) }}" method="POST"
                            onsubmit="return confirm('Chuyển đánh giá này vào thùng rác?');">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-1.5 text-xs font-semibold bg-white border border-red-300 text-red-600 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Xóa
                            </button>
                        </form>
                        @endif
                    </div>

                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Pagination --}}
    @if($reviews->hasPages())
    <div class="flex justify-center">
        {{ $reviews->appends(request()->query())->links() }}
    </div>
    @endif

    @if($reviews->total() > 0)
    <p class="text-xs text-gray-400 text-center">
        Hiển thị <strong class="text-gray-600">{{ $reviews->firstItem() }}</strong>
        – <strong class="text-gray-600">{{ $reviews->lastItem() }}</strong>
        trong <strong class="text-gray-600">{{ $reviews->total() }}</strong> đánh giá
    </p>
    @endif

</div>
@endsection