@extends('layouts.admin')
@section('title', 'Chi tiết tranh chấp')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.disputes.index') }}" class="text-gray-400 hover:text-gray-600">← Quay lại</a>
        <h1 class="text-2xl font-bold text-gray-800">Chi tiết tranh chấp</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-4">
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <div class="text-xs text-gray-400">Mã đơn hàng</div>
                <div class="font-bold">{{ $dispute->order->order_code ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400">Người báo cáo</div>
                <div class="font-bold">{{ $dispute->reporter->username ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400">Loại</div>
                <div class="font-bold">{{ $dispute->type_label }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400">Trạng thái</div>
                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $dispute->status_color }}">
                    {{ $dispute->status_label }}
                </span>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-4">
            <div class="text-xs text-gray-400 mb-2">Mô tả</div>
            <div class="text-sm text-gray-700 whitespace-pre-line">{{ $dispute->description }}</div>
        </div>
    </div>

    @if($dispute->status === 'pending')
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Xử lý tranh chấp</h3>
            
            <form action="{{ route('admin.disputes.resolve', $dispute) }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Trạng thái xử lý</label>
                    <select name="status" required class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
                        <option value="resolved">✅ Đã giải quyết</option>
                        <option value="rejected">❌ Từ chối</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ghi chú xử lý *</label>
                    <textarea name="resolution_note" rows="4" required
                              placeholder="Nhập ghi chú xử lý..."
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm"></textarea>
                </div>
                
                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors">
                    💾 Lưu kết quả
                </button>
            </form>
        </div>
    @endif
</div>
@endsection