@extends('layouts.app')
@section('title', 'Tạo khuyến mãi')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🎁 Tạo khuyến mãi</h1>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($products->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            <p class="text-5xl mb-4">📦</p>
            <p class="mb-4">Bạn chưa có sản phẩm nào.</p>
            <a href="{{ route('seller.products.create') }}" class="text-orange-500 hover:text-orange-600 font-medium">
                Đăng sản phẩm ngay
            </a>
        </div>
    @else
        <form action="{{ route('seller.promotions.store') }}" method="POST" class="space-y-6">
            @csrf
            
            {{-- Bảng giá --}}
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">💰 Bảng giá khuyến mãi</h2>
                <div class="space-y-3">
                    <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-orange-300">
                        <input type="radio" name="promotion_type" value="boost" checked class="accent-orange-500">
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800">🚀 Boost - Tăng lượt hiển thị</div>
                            <div class="text-xs text-gray-500">Sản phẩm được hiển thị nhiều hơn trong danh sách</div>
                        </div>
                        <div class="text-red-600 font-bold">10,000đ</div>
                    </label>
                    
                    <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-orange-300">
                        <input type="radio" name="promotion_type" value="featured" class="accent-orange-500">
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800">⭐ Featured - Nổi bật</div>
                            <div class="text-xs text-gray-500">Sản phẩm hiển thị ở trang chủ</div>
                        </div>
                        <div class="text-red-600 font-bold">50,000đ</div>
                    </label>
                    
                    <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-orange-300">
                        <input type="radio" name="promotion_type" value="highlight" class="accent-orange-500">
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800">✨ Highlight - Làm nổi bật</div>
                            <div class="text-xs text-gray-500">Sản phẩm có viền vàng và badge đặc biệt</div>
                        </div>
                        <div class="text-red-600 font-bold">100,000đ</div>
                    </label>
                </div>
            </div>

            {{-- Chọn sản phẩm --}}
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">📦 Chọn sản phẩm</h2>
                <select name="product_id" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    <option value="">Chọn sản phẩm</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->title }} - {{ number_format($product->price, 0, ',', '.') }}đ 
                            ({{ $product->status === 'active' ? 'Đang bán' : 'Chờ duyệt' }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Thời gian --}}
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">📅 Thời gian</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ngày bắt đầu</label>
                        <input type="datetime-local" name="start_at" required
                               value="{{ old('start_at', now()->format('Y-m-d\TH:i')) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ngày kết thúc</label>
                        <input type="datetime-local" name="end_at" required
                               value="{{ old('end_at', now()->addDays(7)->format('Y-m-d\TH:i')) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition-colors">
                Tạo khuyến mãi
            </button>
        </form>
    @endif
</div>
@endsection