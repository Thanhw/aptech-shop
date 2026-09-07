@extends('layouts.admin')
@section('title', 'Gói VIP')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h1 class="text-xl font-bold text-gray-800">Gói VIP</h1>
        <a href="{{ route('admin.vip.create') }}"
           class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-full w-fit">
            <span>+</span> Thêm gói mới
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @forelse($packages as $package)
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <div class="flex items-start justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-bold text-gray-800">⭐ {{ $package->name }}</span>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $package->status === 'active' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $package->status === 'active' ? 'Đang hoạt động' : 'Đã tắt' }}
                    </span>
                </div>

                <div class="text-2xl font-bold text-red-600 mb-1">{{ number_format($package->price) }}đ</div>
                <div class="text-xs text-gray-400 mb-3">Thời hạn: {{ $package->duration_days }} ngày</div>

                <div class="space-y-2 mb-4">
                    <p class="text-sm text-gray-600">
                        🔥 Tối đa {{ $package->boost_products_limit }} sản phẩm ưu tiên
                    </p>
                    <p class="text-sm text-gray-600">
                        ⭐ Tối đa {{ $package->featured_products_limit }} sản phẩm nổi bật
                    </p>
                    @if($package->description)
                        <p class="text-sm text-gray-400">{{ $package->description }}</p>
                    @endif
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                    <span class="text-xs text-gray-500">{{ $package->user_vips_count ?? 0 }} người đang dùng</span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.vip.edit', $package->id) }}"
                           class="text-sm font-medium text-gray-600 hover:text-orange-600 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-orange-300">
                            Chỉnh sửa
                        </a>
                        <form action="{{ route('admin.vip.destroy', $package->id) }}" method="POST" onsubmit="return confirm('Xóa gói VIP này?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-100 hover:border-red-300">
                                Xóa
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
                Không có gói VIP nào.
            </div>
        @endforelse
    </div>
@endsection