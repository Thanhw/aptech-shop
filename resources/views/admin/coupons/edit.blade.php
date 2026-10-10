@extends('layouts.admin')
@section('title', 'Sửa mã giảm giá')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.coupons.index') }}" class="text-gray-400 hover:text-gray-600">← Quay lại</a>
        <h1 class="text-2xl font-bold text-gray-800">✏️ Sửa mã giảm giá</h1>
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

    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mã giảm giá *</label>
                <input type="text" name="code" value="{{ old('code', $coupon->code) }}" required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm uppercase">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tên mã</label>
                <input type="text" name="name" value="{{ old('name', $coupon->name) }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Mô tả</label>
            <textarea name="description" rows="3" 
                      class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">{{ old('description', $coupon->description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Loại *</label>
                <select name="type" required class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
                    <option value="fixed" {{ $coupon->type === 'fixed' ? 'selected' : '' }}>Số tiền cố định</option>
                    <option value="percentage" {{ $coupon->type === 'percentage' ? 'selected' : '' }}>Phần trăm</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Giá trị *</label>
                <input type="number" name="value" value="{{ old('value', $coupon->value) }}" required min="0"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Đơn tối thiểu</label>
                <input type="number" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" min="0"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Giảm tối đa</label>
                <input type="number" name="max_discount" value="{{ old('max_discount', $coupon->max_discount) }}" min="0"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Số lượt dùng</label>
                <input type="number" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}" min="1"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Bắt đầu *</label>
                <input type="datetime-local" name="start_at" 
                       value="{{ old('start_at', $coupon->start_at->format('Y-m-d\TH:i')) }}" required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kết thúc *</label>
                <input type="datetime-local" name="end_at" 
                       value="{{ old('end_at', $coupon->end_at->format('Y-m-d\TH:i')) }}" required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Trạng thái</label>
            <select name="status" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
                <option value="active" {{ $coupon->status === 'active' ? 'selected' : '' }}>Hoạt động</option>
                <option value="inactive" {{ $coupon->status === 'inactive' ? 'selected' : '' }}>Tạm dừng</option>
                <option value="expired" {{ $coupon->status === 'expired' ? 'selected' : '' }}>Hết hạn</option>
            </select>
        </div>

        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors">
            💾 Lưu thay đổi
        </button>
    </form>
</div>
@endsection