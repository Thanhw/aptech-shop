@extends('layouts.admin')
@section('title', 'Sửa sản phẩm (Admin)')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">✏️ Sửa sản phẩm</h1>
            <p class="text-sm text-gray-500 mt-0.5">
                Của người bán: <span class="font-medium text-gray-700">{{ $product->seller->username ?? '—' }}</span>
            </p>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-2xl p-4 mb-6">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-red-500">⚠️</span>
                <span class="font-semibold text-red-700">Có lỗi xảy ra</span>
            </div>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li class="text-sm text-red-600">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            {{-- Header --}}
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-gray-700">Thông tin sản phẩm #{{ $product->id }}</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Cập nhật thông tin chi tiết</p>
                </div>
                <span class="text-xs text-gray-400">👁️ {{ $product->views }} lượt xem</span>
            </div>

            <div class="p-6 space-y-6">
                {{-- Danh mục --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">🗂️ Danh mục</label>
                    <select name="category_id" required
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tiêu đề --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">📝 Tiêu đề</label>
                    <input type="text" name="title" required value="{{ old('title', $product->title) }}"
                           placeholder="Nhập tiêu đề sản phẩm..."
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                </div>

                {{-- Mô tả --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">📄 Mô tả</label>
                    <textarea name="description" rows="4"
                              placeholder="Mô tả sản phẩm..."
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- Hình thức + Tình trạng --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">💼 Hình thức</label>
                        <select name="listing_type" required
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                            <option value="fixed_price" @selected(old('listing_type', $product->listing_type) === 'fixed_price')>Giá cố định</option>
                            <option value="negotiable" @selected(old('listing_type', $product->listing_type) === 'negotiable')>Có thể thương lượng</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">🔧 Tình trạng</label>
                        <select name="condition_type" required
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                            <option value="new" @selected(old('condition_type', $product->condition_type) === 'new')>Mới</option>
                            <option value="like_new" @selected(old('condition_type', $product->condition_type) === 'like_new')>Như mới</option>
                            <option value="used_good" @selected(old('condition_type', $product->condition_type) === 'used_good')>Đã dùng - Tốt</option>
                            <option value="used_fair" @selected(old('condition_type', $product->condition_type) === 'used_fair')>Đã dùng - Khá</option>
                        </select>
                    </div>
                </div>

                {{-- Giá --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">💰 Giá bán (VNĐ)</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0"
                               placeholder="0"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">💵 Giá gốc (VNĐ)</label>
                        <input type="number" name="original_price" value="{{ old('original_price', $product->original_price) }}" min="0"
                               placeholder="0"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                    </div>
                </div>

                {{-- Số lượng + Trạng thái --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">📦 Số lượng</label>
                        <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" min="1"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">📊 Trạng thái</label>
                        <select name="status" required
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                            <option value="draft" @selected(old('status', $product->status) === 'draft')>📝 Nháp</option>
                            <option value="pending" @selected(old('status', $product->status) === 'pending')>🟡 Chờ duyệt</option>
                            <option value="active" @selected(old('status', $product->status) === 'active')>🟢 Đang hiển thị</option>
                            <option value="sold" @selected(old('status', $product->status) === 'sold')>🔵 Đã bán</option>
                            <option value="expired" @selected(old('status', $product->status) === 'expired')>⏰ Hết hạn</option>
                            <option value="hidden" @selected(old('status', $product->status) === 'hidden')>🔴 Đã ẩn</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" 
                   class="px-5 py-2.5 border border-gray-300 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-100 transition-colors">
                    Hủy
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                    💾 Lưu thay đổi
                </button>
            </div>
        </div>
    </form>
</div>
@endsection