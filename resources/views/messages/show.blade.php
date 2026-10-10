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

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm flex flex-col overflow-hidden"
         style="height: calc(100vh - 180px); min-height: 500px; max-height: 720px;">

        {{-- ==================== HEADER ==================== --}}
        <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-3 shrink-0 bg-white">

            {{-- Back button --}}
            <a href="{{ route('messages.index') }}"
               class="w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>

            {{-- Avatar --}}
            <div class="shrink-0">
                @if($otherUser && $otherUser->avatar)
                    <img src="{{ asset('storage/' . $otherUser->avatar) }}"
                         alt="{{ $otherUser->username }}"
                         class="w-10 h-10 rounded-full object-cover">
                @else
                    <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">
                        {{ mb_strtoupper(mb_substr($otherUser->username ?? 'U', 0, 1)) }}
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-sm text-gray-800 truncate">
                    {{ $otherUser->username ?? 'Người dùng' }}
                </div>
                @if($conversation->product)
                    <a href="{{ route('products.show', $conversation->product->id) }}"
                       class="inline-flex items-center gap-1 text-xs text-orange-600 hover:text-orange-700 hover:underline max-w-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span class="truncate">{{ $conversation->product->title }}</span>
                    </a>
                @else
                    <div class="text-xs text-gray-400">Trò chuyện</div>
                @endif
            </div>

            {{-- View shop --}}
            @if($conversation->product && $conversation->product->store)
                <a href="{{ route('stores.show', $conversation->product->store) }}"
                   class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-orange-600 px-3 py-1.5 rounded-full border border-gray-200 hover:border-orange-300 hover:bg-orange-50 transition-colors shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Xem shop
                </a>
            @endif
        </div>

        {{-- ==================== MESSAGES ==================== --}}
        <div id="messages-container" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50/50">

            {{-- Ngày bắt đầu --}}
            <div class="text-center">
                <span class="inline-block text-[11px] text-gray-400 bg-white border border-gray-200 px-3 py-1 rounded-full">
                    Cuộc trò chuyện bắt đầu
                </span>
            </div>

            @foreach($messages as $message)
                @php
                    $isMine = $message->sender_id === $currentUser->id;
                @endphp

                <div class="flex items-end gap-2 {{ $isMine ? 'justify-end' : 'justify-start' }}">

                    {{-- Avatar người khác (chỉ hiện bên trái) --}}
                    @if(!$isMine)
                        <div class="shrink-0 mb-5">
                            @if($otherUser && $otherUser->avatar)
                                <img src="{{ asset('storage/' . $otherUser->avatar) }}"
                                     alt="{{ $otherUser->username }}"
                                     class="w-7 h-7 rounded-full object-cover">
                            @else
                                <div class="w-7 h-7 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-xs">
                                    {{ mb_strtoupper(mb_substr($otherUser->username ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="max-w-[75%] min-w-0">
                        {{-- Bubble --}}
                        <div class="px-4 py-2.5 text-sm leading-relaxed break-words
                                    {{ $isMine
                                        ? 'bg-orange-500 text-white rounded-2xl rounded-br-sm shadow-sm'
                                        : 'bg-white text-gray-800 border border-gray-200 rounded-2xl rounded-bl-sm shadow-sm' }}">
                            @if($message->content)
                                {{ $message->content }}
                            @endif

                            @if($message->attachment_path)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $message->attachment_path) }}"
                                         alt="Attachment"
                                         class="rounded-lg max-w-full max-h-60 object-cover">
                                </div>
                            @endif
                        </div>

                        {{-- Timestamp --}}
                        <div class="text-[10px] text-gray-400 mt-1 {{ $isMine ? 'text-right' : 'text-left' }} px-1">
                            {{ $message->created_at->format('H:i') }}
                            @if($isMine)
                                <span class="ml-1">
                                    @if($message->is_read)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 inline text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 inline text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @endif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ==================== INPUT ==================== --}}
        <div class="p-3 border-t border-gray-100 bg-white shrink-0">
            <form action="{{ route('messages.store', $conversation->id) }}" method="POST" class="flex items-end gap-2" id="message-form">
                @csrf

                <div class="flex-1 relative">
                    <textarea name="content"
                              id="message-input"
                              rows="1"
                              placeholder="Nhập tin nhắn..."
                              required
                              maxlength="2000"
                              class="w-full border border-gray-200 rounded-2xl px-4 py-2.5 pr-12 text-sm resize-none focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 max-h-32"
                              style="overflow-y: auto;"></textarea>

                    {{-- Char counter --}}
                    <span id="char-counter" class="absolute right-3 bottom-2 text-[10px] text-gray-300">
                        0/2000
                    </span>
                </div>

                <button type="submit"
                        id="send-btn"
                        class="w-11 h-11 rounded-full bg-orange-500 hover:bg-orange-600 text-white flex items-center justify-center transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('messages-container');
    const input = document.getElementById('message-input');
    const form = document.getElementById('message-form');
    const sendBtn = document.getElementById('send-btn');
    const counter = document.getElementById('char-counter');

    /* ============================================
       AUTO-SCROLL xuống tin nhắn cuối
       ============================================ */
    function scrollToBottom(instant = true) {
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }
    scrollToBottom();

    /* ============================================
       AUTO-RESIZE textarea
       ============================================ */
    if (input) {
        input.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 128) + 'px';

            if (counter) {
                counter.textContent = this.value.length + '/2000';
            }
        });

        /* ============================================
           ENTER để gửi, SHIFT+ENTER xuống dòng
           ============================================ */
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (this.value.trim().length > 0) {
                    form.requestSubmit();
                }
            }
        });

        // Focus vào input khi vào trang
        input.focus();
    }

    /* ============================================
       LOADING STATE khi gửi
       ============================================ */
    if (form) {
        form.addEventListener('submit', function () {
            if (sendBtn) {
                sendBtn.disabled = true;
                sendBtn.innerHTML = `
                    <svg class="w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                `;
            }
        });
    }
});
</script>
@endsection