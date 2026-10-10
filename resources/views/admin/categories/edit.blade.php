@extends('layouts.admin')
@section('title', 'Sửa danh mục')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.categories.index') }}"
           class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-800">Sửa danh mục</h1>
            <p class="text-xs text-gray-500 mt-0.5">Cập nhật thông tin danh mục <strong>{{ $category->name }}</strong></p>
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
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-gray-800">Thông tin danh mục</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Mã danh mục: #{{ $category->id }}</p>
                </div>
            </div>

            {{-- Fields --}}
            <div class="p-6 space-y-5">

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Tên danh mục <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" required
                           value="{{ old('name', $category->name) }}"
                           placeholder="Nhập tên danh mục..."
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                </div>

                {{-- Parent --}}
                <div>
                    <label for="parent_id" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Danh mục cha
                    </label>
                    <select id="parent_id" name="parent_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                        <option value="">— Không có (danh mục gốc) —</option>
                        @foreach($parentCategories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('parent_id', $category->parent_id) == $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Mô tả
                    </label>
                    <textarea id="description" name="description" rows="3"
                              placeholder="Mô tả ngắn về danh mục..."
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 resize-none">{{ old('description', $category->description) }}</textarea>
                </div>

                {{-- Image --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Ảnh danh mục
                    </label>

                    @if($category->image)
                        <div class="flex items-center gap-4 mb-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <img src="{{ asset('storage/' . $category->image) }}"
                                 alt="{{ $category->name }}"
                                 class="w-16 h-16 rounded-lg object-cover border border-gray-200">
                            <div class="flex-1">
                                <div class="text-sm font-medium text-gray-700">Ảnh hiện tại</div>
                                <div class="text-xs text-gray-400 mt-0.5">Chọn ảnh mới để thay thế</div>
                            </div>
                        </div>
                    @endif

                    <label class="block cursor-pointer">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-orange-400 hover:bg-orange-50/30 transition-colors">
                            <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-orange-50 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="text-sm font-medium text-gray-700">{{ $category->image ? 'Chọn ảnh mới' : 'Nhấp để chọn ảnh' }}</div>
                            <div class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP — tối đa 2MB</div>
                        </div>
                        <input type="file" name="image" accept="image/*" class="hidden">
                    </label>
                </div>

                {{-- Sort + Status --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sort_order" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Thứ tự hiển thị
                        </label>
                        <input type="number" id="sort_order" name="sort_order" min="0"
                               value="{{ old('sort_order', $category->sort_order) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500">
                        <p class="text-xs text-gray-400 mt-1">Số nhỏ hiển thị trước</p>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Trạng thái
                        </label>
                        <select id="status" name="status"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                            <option value="active" @selected(old('status', $category->status) === 'active')>Hoạt động</option>
                            <option value="inactive" @selected(old('status', $category->status) === 'inactive')>Ẩn</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}"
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