@extends('layouts.app')
@section('title', 'Thông báo')

@section('content')
@php
    $unreadCount = $notifications->whereNull('read_at')->count();
    $currentFilter = request('filter', 'all');
@endphp

<div class="max-w-4xl mx-auto space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if($unreadCount > 0)
                    <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                @endif
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Thông báo</h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    @if($unreadCount > 0)
                        Bạn có <strong class="text-orange-600">{{ $unreadCount }}</strong> thông báo chưa đọc
                    @else
                        Tất cả thông báo đã được đọc
                    @endif
                </p>
            </div>
        </div>

        @if($unreadCount > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST" id="read-all-form">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium text-sm px-4 py-2 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Đánh dấu tất cả đã đọc
                </button>
            </form>
        @endif
    </div>

    {{-- ==================== FILTER TABS ==================== --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-1.5 flex gap-1">
        @php
            $tabs = [
                'all'    => ['label' => 'Tất cả',   'count' => $notifications->total()],
                'unread' => ['label' => 'Chưa đọc', 'count' => $unreadCount],
                'read'   => ['label' => 'Đã đọc',   'count' => $notifications->total() - $unreadCount],
            ];
        @endphp

        @foreach($tabs as $key => $tab)
            <a href="{{ route('notifications.index', ['filter' => $key]) }}"
               class="flex-1 inline-flex items-center justify-center gap-2 text-sm font-medium py-2.5 px-4 rounded-xl transition-colors
                      {{ $currentFilter === $key
                          ? 'bg-orange-500 text-white shadow-sm'
                          : 'text-gray-600 hover:bg-gray-50' }}">
                {{ $tab['label'] }}
                @if($tab['count'] > 0)
                    <span class="text-xs px-1.5 py-0.5 rounded-full
                                 {{ $currentFilter === $key
                                     ? 'bg-white/20 text-white'
                                     : 'bg-gray-100 text-gray-500' }}">
                        {{ $tab['count'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- ==================== NOTIFICATION LIST ==================== --}}
    @if($notifications->isEmpty())
        {{-- Empty state --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-20 text-center">
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <p class="text-gray-600 font-medium mb-1">
                @if($currentFilter === 'unread')
                    Không có thông báo chưa đọc
                @elseif($currentFilter === 'read')
                    Chưa có thông báo nào được đọc
                @else
                    Chưa có thông báo nào
                @endif
            </p>
            <p class="text-sm text-gray-400">
                Các thông báo về đơn hàng, khuyến mãi sẽ xuất hiện ở đây
            </p>
        </div>
    @else
        @php
            // Group theo ngày
            $grouped = $notifications->groupBy(function ($n) {
                $date = $n->created_at;
                if ($date->isToday()) return 'Hôm nay';
                if ($date->isYesterday()) return 'Hôm qua';
                if ($date->greaterThan(now()->subDays(7))) return '7 ngày qua';
                if ($date->greaterThan(now()->subDays(30))) return '30 ngày qua';
                return 'Cũ hơn';
            });
        @endphp

        <div class="space-y-6">
            @foreach($grouped as $groupLabel => $items)
                <div>
                    {{-- Group header --}}
                    <div class="flex items-center gap-3 mb-3 px-1">
                        <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                            {{ $groupLabel }}
                        </h2>
                        <div class="flex-1 h-px bg-gray-200"></div>
                        <span class="text-xs text-gray-400">{{ $items->count() }}</span>
                    </div>

                    {{-- Group items --}}
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden divide-y divide-gray-100">
                        @foreach($items as $notification)
                            @php
                                // Icon + màu theo type
                                $typeConfig = [
                                    'order'     => ['color' => 'blue',    'icon' => 'package'],
                                    'payment'   => ['color' => 'emerald', 'icon' => 'credit-card'],
                                    'promotion' => ['color' => 'pink',    'icon' => 'gift'],
                                    'message'   => ['color' => 'purple',  'icon' => 'chat'],
                                    'system'    => ['color' => 'gray',    'icon' => 'settings'],
                                ];
                                $cfg = $typeConfig[$notification->type] ?? ['color' => 'orange', 'icon' => 'bell'];

                                $isUnread = !$notification->read_at;
                                $data = $notification->data ?? [];
                                $url = $data['url'] ?? null;
                            @endphp

                            <div class="relative flex items-start gap-4 p-4 hover:bg-gray-50 transition-colors group
                                        {{ $isUnread ? 'bg-orange-50/30' : '' }}">

                                {{-- Unread indicator --}}
                                @if($isUnread)
                                    <span class="absolute left-0 top-0 bottom-0 w-1 bg-orange-500 rounded-r"></span>
                                @endif

                                {{-- Icon --}}
                                <div class="w-11 h-11 rounded-full bg-{{ $cfg['color'] }}-50 flex items-center justify-center shrink-0">
                                    @if($cfg['icon'] === 'package')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    @elseif($cfg['icon'] === 'credit-card')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                        </svg>
                                    @elseif($cfg['icon'] === 'gift')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                        </svg>
                                    @elseif($cfg['icon'] === 'chat')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                        </svg>
                                    @elseif($cfg['icon'] === 'settings')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $cfg['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    @endif
                                </div>

                                {{-- Content --}}
                                <div class="flex-1 min-w-0">
                                    {{-- Title --}}
                                    @if($url)
                                        <a href="{{ route('notifications.read', $notification->id) }}?_redirect={{ urlencode($url) }}"
                                           class="block">
                                            <div class="font-semibold text-sm {{ $isUnread ? 'text-gray-900' : 'text-gray-600' }} hover:text-orange-600 transition-colors">
                                                {{ $notification->title }}
                                            </div>
                                        </a>
                                    @else
                                        <div class="font-semibold text-sm {{ $isUnread ? 'text-gray-900' : 'text-gray-600' }}">
                                            {{ $notification->title }}
                                        </div>
                                    @endif

                                    {{-- Content --}}
                                    @if($notification->content)
                                        <div class="text-sm text-gray-500 mt-1 leading-relaxed">
                                            {{ $notification->content }}
                                        </div>
                                    @endif

                                    {{-- Meta --}}
                                    <div class="flex items-center gap-2 text-xs text-gray-400 mt-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>{{ $notification->created_at->diffForHumans() }}</span>
                                        <span>•</span>
                                        <span>{{ $notification->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="flex items-center gap-1 shrink-0">
                                    @if($isUnread)
                                        {{-- Mark as read button --}}
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="w-8 h-8 rounded-full hover:bg-emerald-50 flex items-center justify-center text-gray-400 hover:text-emerald-600 transition-colors"
                                                    title="Đánh dấu đã đọc">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>
                                        </form>

                                        {{-- Unread dot --}}
                                        <span class="w-2 h-2 rounded-full bg-orange-500 ml-1"></span>
                                    @endif

                                    {{-- Arrow if has URL --}}
                                    @if($url)
                                        <a href="{{ route('notifications.read', $notification->id) }}?_redirect={{ urlencode($url) }}"
                                           class="w-8 h-8 rounded-full hover:bg-orange-50 flex items-center justify-center text-gray-400 hover:text-orange-600 transition-colors"
                                           title="Xem chi tiết">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($notifications->hasPages())
            <div>{{ $notifications->appends(request()->query())->links() }}</div>
        @endif
    @endif

</div>

{{-- ==================== LOADING ==================== --}}
<script>
// Loading state cho form "đánh dấu tất cả"
document.getElementById('read-all-form')?.addEventListener('submit', function() {
    const btn = this.querySelector('button');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = `
            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            Đang xử lý...
        `;
    }
});
</script>
@endsection