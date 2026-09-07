@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 border border-gray-100 rounded-xl shadow-sm">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Đăng ký tài khoản</h2>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Tên đăng nhập *</label>
            <input type="text" name="username" id="username" value="{{ old('username') }}" required
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('username') border-red-500 @else border-gray-300 @enderror">
            @error('username')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ Email *</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('email') border-red-500 @else border-gray-300 @enderror">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('phone') border-red-500 @else border-gray-300 @enderror">
            @error('phone')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu *</label>
            <input type="password" name="password" id="password" required
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('password') border-red-500 @else border-gray-300 @enderror">
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Xác nhận mật khẩu *</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>

        <div class="mb-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="become_seller" value="1" class="w-4 h-4 accent-orange-500">
                <span class="text-sm text-gray-700">Tôi muốn trở thành người bán</span>
            </label>
        </div>

        <button type="submit" class="w-full bg-orange-500 text-white py-2.5 rounded-full hover:bg-orange-600 transition duration-200 font-semibold">
            Đăng ký
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600">
        Đã có tài khoản? <a href="{{ route('login') }}" class="text-orange-600 font-medium hover:underline">Đăng nhập</a>
    </p>
</div>
@endsection