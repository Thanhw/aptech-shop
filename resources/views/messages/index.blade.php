@extends('layouts.app')
@section('title', 'Tin nhắn')

@section('content')
    @php
        $currentUser = Auth::user() ?? Auth::guard('api')->user();
        $conversations = \App\Models\Conversation::with(['buyer', 'seller', 'product', 'messages' => function($q) {
            $q->latest()->take(1);
        }])
        ->where(function($q) use ($currentUser) {
            $q->where('buyer_id', $currentUser->id)
              ->orWhere('seller_id', $currentUser->id);
        })
        ->latest()
        ->get();
    @endphp

    <h1 class="text-xl font-bold text-gray-800 mb-5">💬 Tin nhắn</h1>

    @if($conversations->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Chưa có cuộc trò chuyện nào.
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-100 divide-y divide-gray-50">
            @foreach($conversations as $conversation)
                @php
                    $otherUser = $conversation->buyer_id === $currentUser->id 
                        ? $conversation->seller 
                        : $conversation->buyer;
                    $unreadCount = \App\Models\Message::where('conversation_id', $conversation->id)
                        ->where('sender_id', '!=', $currentUser->id)
                        ->where('is_read', false)
                        ->count();
                @endphp
                <a href="{{ route('messages.show', $conversation->id) }}" class="flex items-center gap-4 p-4 hover:bg-gray-50">
                    <div class="w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shrink-0">
                        {{ mb_strtoupper(mb_substr($otherUser->username ?? 'U', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold">{{ $otherUser->username ?? 'Người dùng' }}</span>
                            <span class="text-xs text-gray-400">{{ $conversation->updated_at->diffForHumans() }}</span>
                        </div>
                        @if($conversation->product)
                            <div class="text-xs text-orange-500">{{ $conversation->product->title }}</div>
                        @endif
                        <div class="text-sm text-gray-500 truncate">
                            {{ $conversation->messages->first()->content ?? 'Bắt đầu cuộc trò chuyện' }}
                        </div>
                    </div>
                    @if($unreadCount > 0)
                        <span class="w-6 h-6 rounded-full bg-orange-500 text-white text-xs font-bold flex items-center justify-center">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
@endsection