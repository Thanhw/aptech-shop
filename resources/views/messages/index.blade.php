@extends('layouts.app')
@section('title', 'Tin nhắn')

@section('content')
@php
    $currentUser = Auth::user() ?? Auth::guard('api')->user();

    $conversations = \App\Models\Conversation::with([
        'buyer',
        'seller',
        'product',
        'messages' => fn($q) => $q->latest()->take(1),
    ])
    ->where(fn($q) => $q
        ->where('buyer_id', $currentUser->id)
        ->orWhere('seller_id', $currentUser->id))
    ->latest('updated_at')
    ->get();

    // Đếm số chưa đọc cho mỗi cuộc trò chuyện
    $unreadCounts = \App\Models\Message::whereIn('conversation_id', $conversations->pluck('id'))
        ->where('sender_id', '!=', $currentUser->id)
        ->where('is_read', false)
        ->selectRaw('conversation_id, COUNT(*) as count')
        ->groupBy('conversation_id')
        ->pluck('count', 'conversation_id');

    $totalUnread = $unreadCounts->sum();
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                @if($totalUnread > 0)
                    <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">
                        {{ $totalUnread > 99 ? '99+' : $totalUnread }}
                    </span>
                @endif
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tin nhắn</h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    @if($totalUnread > 0)
                        Bạn có <strong class="text-orange-600">{{ $totalUnread }}</strong> tin nhắn chưa đọc
                    @else
                        Tất cả tin nhắn đã được đọc
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- ==================== SEARCH ==================== --}}
    @if($conversations->isNotEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-3">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       id="conversation-search"
                       placeholder="Tìm kiếm cuộc trò chuyện..."
                       class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
            </div>
        </div>
    @endif

    {{-- ==================== CONVERSATION LIST ==================== --}}
    @if($conversations->isEmpty())
        {{-- Empty state --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-20 text-center">
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <p class="text-gray-600 font-medium mb-1">Chưa có cuộc trò chuyện nào</p>
            <p class="text-sm text-gray-400 mb-5">Bắt đầu trò chuyện với người bán về sản phẩm bạn quan tâm</p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Khám phá sản phẩm
            </a>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden divide-y divide-gray-100" id="conversation-list">
            @foreach($conversations as $conversation)
                @php
                    $otherUser = $conversation->buyer_id === $currentUser->id
                        ? $conversation->seller
                        : $conversation->buyer;

                    $unreadCount = $unreadCounts[$conversation->id] ?? 0;
                    $lastMessage = $conversation->messages->first();

                    // Preview tin nhắn cuối
                    if ($lastMessage) {
                        $preview = $lastMessage->content ?? '[Hình ảnh]';
                        $isMine = $lastMessage->sender_id === $currentUser->id;
                        if ($isMine) {
                            $preview = 'Bạn: ' . $preview;
                        }
                    } else {
                        $preview = 'Bắt đầu cuộc trò chuyện';
                    }
                @endphp

                <a href="{{ route('messages.show', $conversation->id) }}"
                   class="conversation-item flex items-center gap-4 p-4 hover:bg-gray-50 transition-colors
                          {{ $unreadCount > 0 ? 'bg-orange-50/30' : '' }}"
                   data-search="{{ strtolower(($otherUser->username ?? '') . ' ' . ($conversation->product->title ?? '')) }}">

                    {{-- Avatar --}}
                    <div class="relative shrink-0">
                        @if($otherUser && $otherUser->avatar)
                            <img src="{{ asset('storage/' . $otherUser->avatar) }}"
                                 alt="{{ $otherUser->username }}"
                                 class="w-12 h-12 rounded-full object-cover">
                        @else
                            <div class="w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-lg">
                                {{ mb_strtoupper(mb_substr($otherUser->username ?? 'U', 0, 1)) }}
                            </div>
                        @endif

                        {{-- Online dot (giả lập) --}}
                        @if(optional($otherUser)->last_login_at && $otherUser->last_login_at->gt(now()->subMinutes(5)))
                            <span class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 mb-0.5">
                            <span class="font-semibold text-sm text-gray-800 truncate">
                                {{ $otherUser->username ?? 'Người dùng' }}
                            </span>
                            <span class="text-xs text-gray-400 shrink-0">
                                {{ $conversation->updated_at->diffForHumans(null, true) }}
                            </span>
                        </div>

                        {{-- Product tag --}}
                        @if($conversation->product)
                            <div class="inline-flex items-center gap-1 text-xs text-orange-600 bg-orange-50 border border-orange-100 px-2 py-0.5 rounded mb-1 max-w-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <span class="truncate">{{ $conversation->product->title }}</span>
                            </div>
                        @endif

                        {{-- Preview --}}
                        <div class="text-sm truncate {{ $unreadCount > 0 ? 'text-gray-800 font-medium' : 'text-gray-500' }}">
                            {{ $preview }}
                        </div>
                    </div>

                    {{-- Unread badge --}}
                    @if($unreadCount > 0)
                        <span class="shrink-0 min-w-[22px] h-[22px] px-1.5 rounded-full bg-orange-500 text-white text-[11px] font-bold flex items-center justify-center">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- Empty result khi search --}}
        <div id="search-empty" class="hidden bg-white rounded-2xl border border-gray-200 shadow-sm py-16 text-center">
            <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-gray-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <p class="text-gray-600 font-medium">Không tìm thấy cuộc trò chuyện nào</p>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('conversation-search');
    const list = document.getElementById('conversation-list');
    const empty = document.getElementById('search-empty');

    if (!searchInput || !list) return;

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        list.querySelectorAll('.conversation-item').forEach(item => {
            const haystack = item.dataset.search || '';
            const match = haystack.includes(keyword);
            item.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });

        if (empty) {
            empty.classList.toggle('hidden', visibleCount > 0);
        }
        list.classList.toggle('hidden', visibleCount === 0);
    });
});
</script>
@endsection