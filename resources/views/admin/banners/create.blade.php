@extends('layouts.admin')
@section('title', 'Thêm banner')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.banners.index') }}" class="text-gray-400 hover:text-gray-600">← Quay lại</a>
        <h1 class="text-2xl font-bold text-gray-800">🖼️ Thêm banner</h1>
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

    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" 
          class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5">
        @csrf
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Tiêu đề *</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Ảnh banner *</label>
            <input type="file" name="image" accept="image/*" required
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            <p class="text-xs text-gray-400 mt-1">JPG, PNG (tối đa 2MB)</p>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Link</label>
            <input type="url" name="link" value="{{ old('link') }}"
                   placeholder="https://example.com"
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Vị trí *</label>
                <select name="position" required class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
                    <option value="home_top" {{ old('position') === 'home_top' ? 'selected' : '' }}>Trang chủ - Trên</option>
                    <option value="home_middle" {{ old('position') === 'home_middle' ? 'selected' : '' }}>Trang chủ - Giữa</option>
                    <option value="sidebar" {{ old('position') === 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                    <option value="popup" {{ old('position') === 'popup' ? 'selected' : '' }}>Popup</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Thứ tự</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Bắt đầu</label>
                <input type="datetime-local" name="start_at" value="{{ old('start_at') }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kết thúc</label>
                <input type="datetime-local" name="end_at" value="{{ old('end_at') }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors">
            ✅ Thêm banner
        </button>
    </form>
</div>
@endsection