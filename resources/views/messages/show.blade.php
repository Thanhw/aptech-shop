@extends('layouts.app')
@section('title', 'Chi tiết tin nhắn')

@section('content')
    @php
        $currentUser = Auth::user() ?? Auth::guard('api')->user();
        $otherUser = $conversation->buyer_id === $currentUser->id 
            ? $conversation->seller 
            : $conversation->buyer;
    @endphp

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl border border-gray-100 flex flex-col h-[600px]">
            {{-- Header --}}
            <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-3">
                <a href="{{ route('messages.index') }}" class="text-gray-500">←</a>
                <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">
                    {{ mb_strtoupper(mb_substr($otherUser->username ?? 'U', 0, 1)) }}
                </div>
                <div class="flex-1">
                    <div class="font-semibold">{{ $otherUser->username ?? 'Người dùng' }}</div>
                    @if($conversation->product)
                        <a href="{{ route('products.show', $conversation->product->id) }}" class="text-xs text-orange-500 hover:underline">
                            {{ $conversation->product->title }}
                        </a>
                    @endif
                </div>
            </div>

            {{-- Messages --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-3">
                @foreach($messages as $message)
                    <div class="flex {{ $message->sender_id === $currentUser->id ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[70%]">
                            <div class="px-3.5 py-2 rounded-2xl {{ $message->sender_id === $currentUser->id ? 'bg-orange-500 text-white rounded-br-sm' : 'bg-gray-100 text-gray-800 rounded-bl-sm' }}">
                                {{ $message->content }}
                            </div>
                            <div class="text-[11px] text-gray-400 mt-1 {{ $message->sender_id === $currentUser->id ? 'text-right' : '' }}">
                                {{ $message->created_at->format('H:i d/m/Y') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Input --}}
            <div class="p-3 border-t border-gray-100">
                <form action="{{ route('messages.store', $conversation->id) }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="content" placeholder="Nhập tin nhắn..." required
                           class="flex-1 border rounded-full px-4 py-2 focus:ring-2 focus:ring-orange-400">
                    <button type="submit" class="bg-orange-500 text-white px-5 py-2 rounded-full font-semibold">
                        Gửi
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection