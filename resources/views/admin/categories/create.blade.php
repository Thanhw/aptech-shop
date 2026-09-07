@extends('layouts.admin')
@section('title', 'Thêm danh mục')

@section('content')
    <div class="bg-white rounded-xl border border-gray-100 p-6 max-w-lg">
        <h1 class="text-xl font-bold text-gray-800 mb-5">Thêm danh mục mới</h1>
        
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4" enctype="multipart/form-data">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Tên danh mục *</label>
                <input type="text" name="name" required class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Danh mục cha</label>
                <select name="parent_id" class="w-full border rounded-lg px-3 py-2">
                    <option value="">Không có</option>
                    @foreach($parentCategories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Mô tả</label>
                <textarea name="description" rows="3" class="w-full border rounded-lg px-3 py-2"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Ảnh danh mục</label>
                <input type="file" name="image" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Thứ tự</label>
                <input type="number" name="sort_order" value="0" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Trạng thái</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2">
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Ẩn</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold">Thêm danh mục</button>
        </form>
    </div>
@endsection