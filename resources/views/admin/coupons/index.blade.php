@extends('layouts.admin')
@section('title', 'Quản lý mã giảm giá')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">🎟️ Quản lý mã giảm giá</h1>
        <a href="{{ route('admin.coupons.create') }}" 
           class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-full transition-colors">
            + Thêm mã giảm giá
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($coupons->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Chưa có mã giảm giá nào.
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Mã</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Loại</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Giá trị</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Đã dùng</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Thời gian</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Trạng thái</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($coupons as $coupon)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-orange-600">{{ $coupon->code }}</div>
                                @if($coupon->name)
                                    <div class="text-xs text-gray-400">{{ $coupon->name }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($coupon->type === 'percentage')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">Phần trăm</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Cố định</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm font-medium">
                                @if($coupon->type === 'percentage')
                                    {{ $coupon->value }}%
                                @else
                                    {{ number_format($coupon->value, 0, ',', '.') }}đ
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $coupon->usage_count }} / {{ $coupon->usage_limit ?? '∞' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500">
                                {{ $coupon->start_at->format('d/m/Y') }} - {{ $coupon->end_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($coupon->is_valid)
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Đang chạy</span>
                                @elseif($coupon->status === 'expired')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Hết hạn</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">Tạm dừng</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-sm text-blue-600 hover:text-blue-800">Sửa</a>
                                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST"
                                          onsubmit="return confirm('Xóa mã này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-500 hover:text-red-700">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-6">{{ $coupons->links() }}</div>
    @endif
</div>
@endsection