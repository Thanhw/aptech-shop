@extends('layouts.admin')
@section('title', 'Quản lý hoàn tiền')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">💰 Quản lý hoàn tiền</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($refunds->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Chưa có yêu cầu hoàn tiền nào.
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Mã đơn</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Người mua</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Số tiền</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Lý do</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Trạng thái</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Ngày tạo</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($refunds as $refund)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium">{{ $refund->order->order_code ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $refund->order->buyer->username ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-red-600">{{ number_format($refund->amount, 0, ',', '.') }}đ</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($refund->reason, 50) }}</td>
                            <td class="px-6 py-4">
                                @if($refund->status === 'pending')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Chờ xử lý</span>
                                @elseif($refund->status === 'approved')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Đã duyệt</span>
                                @elseif($refund->status === 'completed')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Hoàn tất</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">Từ chối</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $refund->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.refunds.show', $refund) }}" class="text-sm text-blue-600 hover:text-blue-800">Chi tiết</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-6">{{ $refunds->links() }}</div>
    @endif
</div>
@endsection