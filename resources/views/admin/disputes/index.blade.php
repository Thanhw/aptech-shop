@extends('layouts.admin')
@section('title', 'Quản lý tranh chấp')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">⚠️ Quản lý tranh chấp</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($disputes->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Chưa có tranh chấp nào.
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Mã đơn</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Người báo cáo</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Loại</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Trạng thái</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Ngày tạo</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($disputes as $dispute)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium">{{ $dispute->order->order_code ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $dispute->reporter->username ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $dispute->type_label }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $dispute->status_color }}">
                                    {{ $dispute->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $dispute->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.disputes.show', $dispute) }}" class="text-sm text-blue-600 hover:text-blue-800">Chi tiết</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-6">{{ $disputes->links() }}</div>
    @endif
</div>
@endsection