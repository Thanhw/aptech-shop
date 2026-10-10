@extends('layouts.app')
@section('title', 'Lịch sử tìm kiếm')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">🔍 Lịch sử tìm kiếm</h1>
        
        @if($histories->count() > 0)
            <form action="{{ route('search-history.clear') }}" method="POST"
                  onsubmit="return confirm('Xóa tất cả lịch sử tìm kiếm?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">
                    🗑️ Xóa tất cả
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($histories->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            <p class="text-5xl mb-4">🔍</p>
            <p>Chưa có lịch sử tìm kiếm nào.</p>
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-100 divide-y divide-gray-50">
            @foreach($histories as $history)
                <a href="{{ route('home', ['keyword' => $history->keyword]) }}" 
                   class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition-colors">
                    <span class="text-lg">🔍</span>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800 truncate">{{ $history->keyword }}</div>
                        <div class="text-xs text-gray-400">{{ $history->created_at->diffForHumans() }}</div>
                    </div>
                    <span class="text-gray-300">→</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection