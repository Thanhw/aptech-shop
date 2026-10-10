@extends('layouts.app')
@section('title', 'Chi tiết tranh chấp')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('disputes.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Chi tiết tranh chấp</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-100 p-6 mb-4">
        <div class="flex items-center justify-between mb-4">
            <div>
                <div class="text-sm text-gray-400">Mã đơn hàng</div>
                <div class="font-bold text-gray-800">{{ $dispute->order->order_code ?? '—' }}</div>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $dispute->status_color }}">
                {{ $dispute->status_label }}
            </span>
        </div>

        <div class="space-y-3 text-sm">
            <div>
                <div class="text-gray-500 mb-1">Loại tranh chấp</div>
                <div class="font-medium">{{ $dispute->type_label }}</div>
            </div>
            <div>
                <div class="text-gray-500 mb-1">Mô tả</div>
                <div class="text-gray-700 whitespace-pre-line">{{ $dispute->description }}</div>
            </div>
            <div>
                <div class="text-gray-500 mb-1">Ngày tạo</div>
                <div>{{ $dispute->created_at->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        @if($dispute->resolution_note)
            <div class="mt-4 pt-4 border-t border-gray-100">
                <div class="text-sm font-semibold text-gray-700 mb-2">✅ Phản hồi từ Admin</div>
                <div class="bg-green-50 border border-green-200 rounded-lg p-3 text-sm text-gray-700">
                    {{ $dispute->resolution_note }}
                </div>
            </div>
        @endif
    </div>

    @if($dispute->status === 'pending')
        <form action="{{ route('disputes.cancel', $dispute) }}" method="POST"
              onsubmit="return confirm('Hủy tranh chấp này?');">
            @csrf
            @method('PATCH')
            <button type="submit" class="w-full border border-red-300 text-red-600 font-semibold py-3 rounded-xl hover:bg-red-50 transition-colors">
                ❌ Hủy tranh chấp
            </button>
        </form>
    @endif
</div>
@endsection