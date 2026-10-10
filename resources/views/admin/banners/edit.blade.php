@extends('layouts.admin')
@section('title', 'Sửa banner')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.banners.index') }}" class="text-gray-400 hover:text-gray-600">← Quay lại</a>
        <h1 class="text-2xl font-bold text-gray-800">✏️ Sửa banner</h1>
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

    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" 
          class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Tiêu đề *</label>
            <input type="text" name="title" value="{{ old('title', $banner->title) }}" required
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Ảnh banner</label>
            @if($banner->image)
                <img src="{{ asset('storage/' . $banner->image) }}" 
                     alt="{{ $banner->title }}"
                     class="w-full h-40 object-cover rounded-xl mb-2">
            @endif
            <input type="file" name="image" accept="image/*"
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Link</label>
            <input type="url" name="link" value="{{ old('link', $banner->link) }}"
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Vị trí *</label>
                <select name="position" required class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
                    <option value="home_top" {{ $banner->position === 'home_top' ? 'selected' : '' }}>Trang chủ - Trên</option>
                    <option value="home_middle" {{ $banner->position === 'home_middle' ? 'selected' : '' }}>Trang chủ - Giữa</option>
                    <option value="sidebar" {{ $banner->position === 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                    <option value="popup" {{ $banner->position === 'popup' ? 'selected' : '' }}>Popup</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" min="0"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Bắt đầu</label>
                <input type="datetime-local" name="start_at" 
                       value="{{ old('start_at', $banner->start_at?->format('Y-m-d\TH:i')) }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kết thúc</label>
                <input type="datetime-local" name="end_at" 
                       value="{{ old('end_at', $banner->end_at?->format('Y-m-d\TH:i')) }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Trạng thái</label>
            <select name="status" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
                <option value="active" {{ $banner->status === 'active' ? 'selected' : '' }}>Hoạt động</option>
                <option value="inactive" {{ $banner->status === 'inactive' ? 'selected' : '' }}>Ẩn</option>
            </select>
        </div>

        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors">
            💾 Lưu thay đổi
        </button>
    </form>
</div>
@endsection