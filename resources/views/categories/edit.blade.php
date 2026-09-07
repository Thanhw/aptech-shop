@extends('layouts.admin')
@section('title', 'Sửa danh mục')

@section('content')
    <div class="bg-white rounded-xl border border-gray-100 p-6 max-w-lg">
        <h1 class="text-xl font-bold text-gray-800 mb-5">✏️ Sửa danh mục</h1>
        
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục cha</label>
                <select name="parent_id" class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    <option value="">-- Không có (danh mục gốc) --</option>
                    @foreach($parentCategories as $cat)  {{-- ← SỬA THÀNH $parentCategories --}}
                        @if($cat->id !== $category->id)
                            <option value="{{ $cat->id }}" {{ $category->parent_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên danh mục *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
                <textarea name="description" rows="3" 
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh danh mục</label>
                @if($category->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $category->image) }}" 
                             alt="{{ $category->name }}"
                             class="w-20 h-20 rounded-lg object-cover">
                    </div>
                @endif
                <input type="file" name="image" class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    <option value="active" {{ $category->status === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="inactive" {{ $category->status === 'inactive' ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2 rounded-lg font-semibold transition-colors">
                Cập nhật
            </button>
        </form>
    </div>
@endsection