@extends('layouts.app')
@section('title', 'Tạo tranh chấp')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('orders.show', $order) }}" class="text-gray-400 hover:text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">⚠️ Tạo tranh chấp</h1>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Thông tin đơn hàng --}}
    <div class="bg-white rounded-xl border border-gray-100 p-5 mb-4">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">📦 Đơn hàng</h2>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Mã đơn</span>
                <span class="font-medium">{{ $order->order_code }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Tổng tiền</span>
                <span class="font-bold text-red-600">{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
            </div>
        </div>
    </div>

    <form action="{{ route('disputes.store', $order) }}" method="POST" class="bg-white rounded-xl border border-gray-100 p-6">
        @csrf
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Loại tranh chấp *</label>
            <select name="type" required class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
                <option value="">-- Chọn loại --</option>
                <option value="not_received" {{ old('type') === 'not_received' ? 'selected' : '' }}>📭 Chưa nhận được hàng</option>
                <option value="not_as_described" {{ old('type') === 'not_as_described' ? 'selected' : '' }}>❌ Hàng không đúng mô tả</option>
                <option value="damaged" {{ old('type') === 'damaged' ? 'selected' : '' }}>💔 Hàng bị hư hỏng</option>
                <option value="other" {{ old('type') === 'other' ? 'selected' : '' }}>📝 Khác</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Mô tả chi tiết *</label>
            <textarea name="description" rows="5" required
                      placeholder="Vui lòng mô tả chi tiết vấn đề bạn gặp phải..."
                      class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">{{ old('description') }}</textarea>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-4">
            <div class="text-sm text-amber-800">
                ⚠️ <strong>Lưu ý:</strong> Tranh chấp sẽ được admin xem xét trong vòng 48h. 
                Vui lòng cung cấp đầy đủ thông tin để được hỗ trợ nhanh nhất.
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors">
                Gửi tranh chấp
            </button>
            <a href="{{ route('orders.show', $order) }}" 
               class="flex-1 text-center border border-gray-300 text-gray-700 font-semibold py-3 rounded-xl hover:bg-gray-50 transition-colors">
                Hủy
            </a>
        </div>
    </form>
</div>
@endsection