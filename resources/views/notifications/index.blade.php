@extends('layouts.app')
@section('title', 'Thông báo')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-5">
            <h1 class="text-xl font-bold text-gray-800">🔔 Thông báo</h1>
            @if($notifications->whereNull('read_at')->count() > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-orange-500 hover:underline">Đánh dấu tất cả đã đọc</button>
                </form>
            @endif
        </div>

        @if($notifications->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
                Không có thông báo nào.
            </div>
        @else
            <div class="bg-white rounded-xl border border-gray-100 divide-y divide-gray-50">
                @foreach($notifications as $notification)
                    <div class="flex items-start gap-3 p-4 {{ $notification->read_at ? '' : 'bg-orange-50/50' }}">
                        <span class="text-xl">
                            @if($notification->type === 'order') 📦
                            @elseif($notification->type === 'payment') 💰
                            @elseif($notification->type === 'promotion') 🎁
                            @else 🔔
                            @endif
                        </span>
                        <div class="flex-1">
                            <div class="font-semibold {{ $notification->read_at ? 'text-gray-600' : 'text-gray-800' }}">
                                {{ $notification->title }}
                            </div>
                            @if($notification->content)
                                <div class="text-sm text-gray-500 mt-1">{{ $notification->content }}</div>
                            @endif
                            <div class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</div>
                        </div>
                        @if(!$notification->read_at)
                            <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $notifications->links() }}</div>
        @endif
    </div>
@endsection