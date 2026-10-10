@extends('layouts.app')
@section('title', 'Tranh chấp của tôi')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">⚠️ Tranh chấp của tôi</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($disputes->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            <p class="text-5xl mb-4">⚠️</p>
            <p>Bạn chưa có tranh chấp nào.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach($disputes as $dispute)
                <a href="{{ route('disputes.show', $dispute) }}" 
                   class="block bg-white rounded-xl border border-gray-100 p-5 hover:shadow-lg transition-all">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <div class="font-semibold text-gray-800">Đơn hàng #{{ $dispute->order->order_code ?? '—' }}</div>
                            <div class="text-xs text-gray-400">{{ $dispute->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $dispute->status_color }}">
                            {{ $dispute->status_label }}
                        </span>
                    </div>
                    <div class="text-sm text-gray-600 line-clamp-2">{{ $dispute->description }}</div>
                    <div class="text-xs text-gray-400 mt-2">Loại: {{ $dispute->type_label }}</div>
                </a>
            @endforeach
        </div>
        
        <div class="mt-6">{{ $disputes->links() }}</div>
    @endif
</div>
@endsection