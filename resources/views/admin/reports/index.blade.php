@extends('layouts.admin')
@section('title', 'Quản lý báo cáo')

@section('content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">Quản lý báo cáo</h1>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 text-xs bg-gray-50">
                    <th class="px-5 py-3 font-medium">Người báo cáo</th>
                    <th class="px-5 py-3 font-medium">Lý do</th>
                    <th class="px-5 py-3 font-medium">Đối tượng</th>
                    <th class="px-5 py-3 font-medium">Trạng thái</th>
                    <th class="px-5 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr class="border-t border-gray-50">
                        <td class="px-5 py-3">{{ $report->reporter->username ?? '—' }}</td>
                        <td class="px-5 py-3">{{ $report->reason }}</td>
                        <td class="px-5 py-3">
                            @if($report->reportedUser)
                                User: {{ $report->reportedUser->username }}
                            @elseif($report->product)
                                Product: {{ $report->product->title }}
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">
                                {{ $report->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.reports.show', $report) }}" class="text-blue-600 text-sm">Xem</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center text-gray-500">Không có báo cáo nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $reports->links() }}</div>
@endsection