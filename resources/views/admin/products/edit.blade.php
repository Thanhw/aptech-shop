@extends('layouts.admin')
@section('title', 'Sửa sản phẩm')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.products.index') }}"
           class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-800">Sửa sản phẩm</h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Của người bán: <strong class="text-gray-700">{{ $product->seller->username ?? '—' }}</strong>
            </p>
        </div>
    </div>

    {{-- Errors --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
            <div class="flex items-center gap-2 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span class="font-semibold text-red-700 text-sm">Có lỗi xảy ra</span>
            </div>
            <ul class="list-disc list-inside space-y-1 text-sm text-red-600 pl-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-gray-800">Thông tin sản phẩm #{{ $product->id }}</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Cập nhật thông tin chi tiết</p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 text-xs text-gray-500 px-3 py-1.5 bg-gray-50 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    {{ number_format($product->views) }} lượt xem
                </span>
            </div>

            {{-- Fields --}}
            <div class="p-6 space-y-5">

                {{-- Category --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Danh mục <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Tiêu đề <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" required
                           value="{{ old('title', $product->title) }}"
                           placeholder="Nhập tiêu đề sản phẩm..."
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Mô tả
                    </label>
                    <textarea name="description" rows="4"
                              placeholder="Mô tả sản phẩm..."
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 resize-none">{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- Listing + Condition --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Hình thức</label>
                        <select name="listing_type" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                            <option value="fixed_price" @selected(old('listing_type', $product->listing_type) === 'fixed_price')>Giá cố định</option>
                            <option value="negotiable" @selected(old('listing_type', $product->listing_type) === 'negotiable')>Có thể thương lượng</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tình trạng</label>
                        <select name="condition_type" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                            <option value="new" @selected(old('condition_type', $product->condition_type) === 'new')>Mới</option>
                            <option value="like_new" @selected(old('condition_type', $product->condition_type) === 'like_new')>Như mới</option>
                            <option value="used_good" @selected(old('condition_type', $product->condition_type) === 'used_good')>Đã dùng - Tốt</option>
                            <option value="used_fair" @selected(old('condition_type', $product->condition_type) === 'used_fair')>Đã dùng - Khá</option>
                        </select>
                    </div>
                </div>

                {{-- Prices --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Giá bán (VNĐ)</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0"
                               placeholder="0"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Giá gốc (VNĐ)</label>
                        <input type="number" name="original_price" value="{{ old('original_price', $product->original_price) }}" min="0"
                               placeholder="0"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500">
                    </div>
                </div>

                {{-- Quantity + Status --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Số lượng</label>
                        <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" min="1"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Trạng thái</label>
                        <select name="status" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                            <option value="draft" @selected(old('status', $product->status) === 'draft')>Nháp</option>
                            <option value="pending" @selected(old('status', $product->status) === 'pending')>Chờ duyệt</option>
                            <option value="active" @selected(old('status', $product->status) === 'active')>Đang bán</option>
                            <option value="sold" @selected(old('status', $product->status) === 'sold')>Đã bán</option>
                            <option value="expired" @selected(old('status', $product->status) === 'expired')>Hết hạn</option>
                            <option value="hidden" @selected(old('status', $product->status) === 'hidden')>Đã ẩn</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}"
                   class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Hủy
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Lưu thay đổi
                </button>
            </div>
        </div>
    </form>
</div>
@endsection