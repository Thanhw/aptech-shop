@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 border border-gray-100 rounded-xl shadow-sm">
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Đăng nhập tài khoản</h2>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   class="w-full px-3 py-2 !border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('email') !border-red-500 @else !border-gray-300 @enderror">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
            <input type="password" name="password" id="password" required
                   class="w-full px-3 py-2 !border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 @error('password') !border-red-500 @else !border-gray-300 @enderror">
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full bg-orange-500 text-white py-2.5 rounded-full hover:bg-orange-600 transition duration-200 font-semibold">
            Đăng nhập
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600">
        Chưa có tài khoản? <a href="{{ route('register') }}" class="text-orange-600 font-medium hover:underline">Đăng ký ngay</a>
    </p>
</div>
@endsection