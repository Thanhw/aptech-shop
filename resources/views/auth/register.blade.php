@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 border border-gray-100 rounded-xl shadow-sm">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Đăng ký tài khoản</h2>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        {{-- Chọn vai trò --}}
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">Bạn muốn đăng ký với vai trò gì? *</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="relative flex flex-col items-center gap-1.5 border-2 rounded-xl px-4 py-4 cursor-pointer transition-colors
                               {{ old('role', 'buyer') === 'buyer' ? 'border-orange-500 bg-orange-50' : 'border-gray-200 hover:border-orange-300' }}">
                    <input type="radio" name="role" value="buyer" class="peer absolute opacity-0" {{ old('role', 'buyer') === 'buyer' ? 'checked' : '' }}>
                    <span class="text-2xl">🛍️</span>
                    <span class="text-sm font-semibold text-gray-800">Người mua</span>
                    <span class="text-xs text-gray-400 text-center">Tìm và mua đồ cũ</span>
                </label>

                <label class="relative flex flex-col items-center gap-1.5 border-2 rounded-xl px-4 py-4 cursor-pointer transition-colors
                               {{ old('role') === 'seller' ? 'border-orange-500 bg-orange-50' : 'border-gray-200 hover:border-orange-300' }}">
                    <input type="radio" name="role" value="seller" class="peer absolute opacity-0" {{ old('role') === 'seller' ? 'checked' : '' }}>
                    <span class="text-2xl">🏷️</span>
                    <span class="text-sm font-semibold text-gray-800">Người bán</span>
                    <span class="text-xs text-gray-400 text-center">Đăng tin, bán đồ cũ</span>
                </label>
            </div>
            @error('role')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Họ và tên *</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                   class="w-full px-3 py-2 !border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('name') !border-red-500 @else !border-gray-300 @enderror">
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ Email *</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   class="w-full px-3 py-2 !border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('email') !border-red-500 @else !border-gray-300 @enderror">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                   class="w-full px-3 py-2 !border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('phone') !border-red-500 @else !border-gray-300 @enderror">
            @error('phone')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ</label>
            <input type="text" name="address" id="address" value="{{ old('address') }}"
                   class="w-full px-3 py-2 !border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('address') !border-red-500 @else !border-gray-300 @enderror">
            @error('address')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu *</label>
            <input type="password" name="password" id="password" required
                   class="w-full px-3 py-2 !border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('password') !border-red-500 @else !border-gray-300 @enderror">
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Xác nhận mật khẩu *</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                   class="w-full px-3 py-2 !border !border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>

        <button type="submit" class="w-full bg-orange-500 text-white py-2.5 rounded-full hover:bg-orange-600 transition duration-200 font-semibold">
            Đăng ký
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600">
        Đã có tài khoản? <a href="{{ route('login') }}" class="text-orange-600 font-medium hover:underline">Đăng nhập</a>
    </p>
</div>

<script>
    // Highlight thẻ role đang chọn khi bấm
    document.querySelectorAll('input[name="role"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('input[name="role"]').forEach(r => {
                const label = r.closest('label');
                if (r.checked) {
                    label.classList.add('border-orange-500', 'bg-orange-50');
                    label.classList.remove('border-gray-200');
                } else {
                    label.classList.remove('border-orange-500', 'bg-orange-50');
                    label.classList.add('border-gray-200');
                }
            });
        });
    });
</script>
@endsection