@extends('layouts.admin')
@section('title', 'Thêm gói VIP')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.vip.index') }}" class="text-gray-400 hover:text-gray-600">← Quay lại</a>
        <h1 class="text-2xl font-bold text-gray-800">➕ Thêm gói VIP</h1>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li class="text-sm text-red-600">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.vip.store') }}" method="POST">
        @csrf
        
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tên gói *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="VD: Gói VIP 30 ngày"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mô tả</label>
                <textarea name="description" rows="3" placeholder="Mô tả gói VIP..."
                          class="w-full border border-gray-300 rounded-xl px-4 py-3">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Giá (VNĐ) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="0"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Thời hạn (ngày) *</label>
                    <input type="number" name="duration_days" value="{{ old('duration_days') }}" required min="1"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Số sản phẩm Boost</label>
                    <input type="number" name="boost_products_limit" value="{{ old('boost_products_limit', 0) }}" min="0"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Số sản phẩm Featured</label>
                    <input type="number" name="featured_products_limit" value="{{ old('featured_products_limit', 0) }}" min="0"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Trạng thái</label>
                <select name="status" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Ẩn</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl">
                Tạo gói VIP
            </button>
        </div>
    </form>
</div>
@endsection