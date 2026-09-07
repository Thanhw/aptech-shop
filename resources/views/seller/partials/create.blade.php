@extends('layouts.app')
@section('title', 'Đăng ký người bán')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 border border-gray-100 rounded-xl shadow-sm">
    <h1 class="text-xl font-bold text-gray-800 mb-6 text-center">Đăng ký trở thành người bán</h1>
    
    <form action="{{ route('seller.profile.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tên shop *</label>
            <input type="text" name="shop_name" required 
                   value="{{ old('shop_name') }}"
                   placeholder="VD: Shop Đồ Cũ Giá Tốt"
                   class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-orange-400">
            @error('shop_name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Giới thiệu shop</label>
            <textarea name="bio" rows="4" 
                      placeholder="Mô tả về shop của bạn..."
                      class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-orange-400">{{ old('bio') }}</textarea>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh đại diện shop</label>
            <input type="file" name="avatar" accept="image/*"
                   class="w-full px-3 py-2 border rounded-lg">
        </div>
        
        <div class="bg-amber-50 border border-amber-200 rounded-lg p-3">
            <p class="text-sm text-amber-700">
                ⚠️ Sau khi đăng ký, hồ sơ của bạn sẽ được admin xét duyệt trước khi có thể bán hàng.
            </p>
        </div>
        
        <button type="submit" class="w-full bg-orange-500 text-white py-2.5 rounded-full hover:bg-orange-600 font-semibold">
            Gửi đăng ký
        </button>
    </form>
</div>
@endsection