@extends('layouts.app')
@section('title', 'Chăm sóc khách hàng - Kênh người bán')

@section('content')
    @php
        $currentUser = Auth::user() ?? Auth::guard('api')->user();
        $conversations = $currentUser ? \App\Models\Conversation::with(['buyer', 'product', 'messages' => function($q) {
            $q->latest()->take(1);
        }])
        ->where('seller_id', $currentUser->id)
        ->latest()
        ->get() : collect();
    @endphp

    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0">
            <h1 class="text-xl font-bold text-gray-800 mb-5">Chăm sóc khách hàng</h1>

            @if($conversations->isEmpty())
                <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
                    Chưa có cuộc trò chuyện nào.
                </div>
            @else
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden flex flex-col md:flex-row h-[560px]">
                    <div class="w-full md:w-72 shrink-0 border-b md:border-b-0 md:border-r border-gray-100 overflow-y-auto">
                        @foreach($conversations as $conversation)
                            <a href="{{ route('messages.show', $conversation->id) }}" 
                               class="flex items-start gap-3 px-4 py-3 border-b border-gray-50 hover:bg-gray-50 {{ $loop->first ? 'bg-orange-50' : '' }}">
                                <span class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ mb_strtoupper(mb_substr($conversation->buyer->username ?? 'U', 0, 1)) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-gray-800 truncate">{{ $conversation->buyer->username ?? 'Người mua' }}</span>
                                        <span class="text-[11px] text-gray-400 shrink-0">{{ $conversation->updated_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="text-xs text-gray-500 truncate mt-0.5">
                                        {{ $conversation->messages->first()->content ?? 'Bắt đầu cuộc trò chuyện' }}
                                    </div>
                                    @if($conversation->product)
                                        <div class="text-[11px] text-orange-500 truncate mt-0.5">Về: {{ $conversation->product->title }}</div>
                                    @endif
                                </div>
                                @php
                                    $unreadCount = \App\Models\Message::where('conversation_id', $conversation->id)
                                        ->where('sender_id', '!=', $currentUser->id)
                                        ->where('is_read', false)
                                        ->count();
                                @endphp
                                @if($unreadCount > 0)
                                    <span class="w-5 h-5 rounded-full bg-orange-500 text-white text-[10px] font-bold flex items-center justify-center shrink-0">{{ $unreadCount }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>

                    <div class="flex-1 flex items-center justify-center min-w-0 p-8">
                        <div class="text-center text-gray-400">
                            <div class="text-4xl mb-3">💬</div>
                            <p class="text-sm">Chọn một cuộc trò chuyện để xem tin nhắn</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection