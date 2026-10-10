@extends('layouts.admin')
@section('title', 'Thêm mã giảm giá')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.coupons.index') }}" class="text-gray-400 hover:text-gray-600">← Quay lại</a>
        <h1 class="text-2xl font-bold text-gray-800">🎟️ Thêm mã giảm giá</h1>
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

    <form action="{{ route('admin.coupons.store') }}" method="POST" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5">
        @csrf
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mã giảm giá *</label>
                <input type="text" name="code" value="{{ old('code') }}" required
                       placeholder="VD: SUMMER2026"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm uppercase">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tên mã</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="VD: Khuyến mãi hè"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Mô tả</label>
            <textarea name="description" rows="3" 
                      class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Loại *</label>
                <select name="type" required class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
                    <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Số tiền cố định</option>
                    <option value="percentage" {{ old('type') === 'percentage' ? 'selected' : '' }}>Phần trăm</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Giá trị *</label>
                <input type="number" name="value" value="{{ old('value') }}" required min="0"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Đơn tối thiểu</label>
                <input type="number" name="min_order_amount" value="{{ old('min_order_amount', 0) }}" min="0"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Giảm tối đa</label>
                <input type="number" name="max_discount" value="{{ old('max_discount') }}" min="0"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Số lượt dùng</label>
                <input type="number" name="usage_limit" value="{{ old('usage_limit') }}" min="1"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Bắt đầu *</label>
                <input type="datetime-local" name="start_at" value="{{ old('start_at') }}" required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kết thúc *</label>
                <input type="datetime-local" name="end_at" value="{{ old('end_at') }}" required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors">
            ✅ Tạo mã giảm giá
        </button>
    </form>
</div>
@endsection