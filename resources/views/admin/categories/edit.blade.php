@extends('layouts.admin')
@section('title', 'Sửa danh mục')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.categories.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">✏️ Sửa danh mục</h1>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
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

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            {{-- Header --}}
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-700">Thông tin danh mục</h2>
            </div>

            <div class="p-6 space-y-6">
                {{-- Tên danh mục --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tên danh mục <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required 
                           placeholder="Nhập tên danh mục..."
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                </div>

                {{-- Danh mục cha --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Danh mục cha</label>
                    <select name="parent_id" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                        <option value="">-- Không có (danh mục gốc) --</option>
                        @foreach($parentCategories as $cat)
                            <option value="{{ $cat->id }}" {{ $category->parent_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Chọn danh mục cha nếu đây là danh mục con</p>
                </div>

                {{-- Mô tả --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Mô tả</label>
                    <textarea name="description" rows="4" 
                              placeholder="Mô tả ngắn về danh mục này..."
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">{{ old('description', $category->description) }}</textarea>
                </div>

                {{-- Ảnh danh mục --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Ảnh danh mục</label>
                    
                    @if($category->image)
                        <div class="flex items-center gap-4 mb-3">
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $category->image) }}" 
                                     alt="{{ $category->name }}"
                                     class="w-24 h-24 rounded-xl object-cover border border-gray-200">
                                <div class="absolute inset-0 bg-black/50 rounded-xl opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                    <span class="text-white text-xs">Ảnh hiện tại</span>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500">
                                <p>Chọn ảnh mới để thay thế</p>
                                <p class="text-xs text-gray-400 mt-1">JPG, PNG (tối đa 2MB)</p>
                            </div>
                        </div>
                    @endif
                    
                    <label class="block cursor-pointer">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-orange-400 transition-colors">
                            <div class="text-3xl mb-2">📁</div>
                            <div class="text-sm text-gray-600 font-medium">Nhấp để chọn ảnh</div>
                            <div class="text-xs text-gray-400 mt-1">hoặc kéo thả ảnh vào đây</div>
                        </div>
                        <input type="file" name="image" accept="image/*" class="hidden">
                    </label>
                </div>

                {{-- Thứ tự + Trạng thái --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Thứ tự hiển thị</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                        <p class="text-xs text-gray-400 mt-1">Số nhỏ hiển thị trước</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Trạng thái</label>
                        <select name="status" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                            <option value="active" {{ $category->status === 'active' ? 'selected' : '' }}>
                                🟢 Hoạt động
                            </option>
                            <option value="inactive" {{ $category->status === 'inactive' ? 'selected' : '' }}>
                                🔴 Ẩn
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" 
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