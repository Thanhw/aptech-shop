@extends('layouts.admin')
@section('title', 'Quản lý gói VIP')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">⭐ Quản lý gói VIP</h1>
            <p class="text-sm text-gray-500 mt-1">Tất cả gói VIP trên hệ thống</p>
        </div>
        <a href="{{ route('admin.vip.create') }}" 
           class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
            <span class="text-lg">+</span> Thêm gói VIP
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($packages->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 py-20 text-center">
            <div class="text-6xl mb-4">⭐</div>
            <p class="text-gray-500 mb-4">Chưa có gói VIP nào</p>
            <a href="{{ route('admin.vip.create') }}" class="text-orange-500 hover:text-orange-600 font-medium">
                + Tạo gói VIP đầu tiên
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($packages as $package)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-amber-400 to-orange-500 text-white">
                        <h3 class="text-lg font-bold">{{ $package->name }}</h3>
                    </div>
                    
                    <div class="p-6">
                        <div class="text-center mb-4">
                            <div class="text-3xl font-bold text-gray-800">
                                {{ number_format($package->price, 0, ',', '.') }}đ
                            </div>
                            <div class="text-xs text-gray-400 mt-1">{{ $package->duration_days }} ngày</div>
                        </div>
                        
                        <div class="space-y-2 text-sm text-gray-600 mb-4">
                            <div>🚀 Boost: {{ $package->boost_products_limit }} sản phẩm</div>
                            <div>⭐ Featured: {{ $package->featured_products_limit }} sản phẩm</div>
                            <div>👥 Người dùng: {{ $package->user_vips_count ?? 0 }}</div>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.vip.edit', $package) }}" 
                               class="flex-1 text-center text-sm text-blue-600 border border-blue-200 rounded-lg py-2 hover:bg-blue-50">
                                ✏️ Sửa
                            </a>
                            <form action="{{ route('admin.vip.destroy', $package) }}" method="POST" class="flex-1"
                                  onsubmit="return confirm('Xóa gói VIP này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-sm text-red-500 border border-red-200 rounded-lg py-2 hover:bg-red-50">
                                    🗑️ Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection