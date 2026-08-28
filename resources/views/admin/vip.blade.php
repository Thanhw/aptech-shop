@extends('layouts.admin')
@section('title', 'Gói VIP')

@section('admin-content')
    @php
        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI DỮ LIỆU THẬT ====
        $packages = [
            ['name' => 'VIP Tuần', 'price' => 49000, 'duration' => '7 ngày', 'subscribers' => 128, 'perk' => 'Ưu tiên hiển thị đầu trang tìm kiếm', 'active' => true],
            ['name' => 'VIP Tháng', 'price' => 149000, 'duration' => '30 ngày', 'subscribers' => 312, 'perk' => 'Ưu tiên hiển thị + Huy hiệu VIP', 'active' => true],
            ['name' => 'VIP Quý', 'price' => 349000, 'duration' => '90 ngày', 'subscribers' => 74, 'perk' => 'Toàn bộ quyền lợi VIP Tháng + hỗ trợ riêng', 'active' => true],
            ['name' => 'VIP Năm', 'price' => 990000, 'duration' => '365 ngày', 'subscribers' => 9, 'perk' => 'Toàn bộ quyền lợi + ưu đãi phí sàn', 'active' => false],
        ];
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h1 class="text-xl font-bold text-gray-800">Gói VIP</h1>
        <button type="button" title="Giao diện demo — chưa xử lý"
                class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-full w-fit">
            <span>+</span> Thêm gói mới
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach($packages as $p)
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <div class="flex items-start justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-bold text-gray-800">⭐ {{ $p['name'] }}</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-not-allowed" title="Giao diện demo — chưa xử lý">
                        <input type="checkbox" {{ $p['active'] ? 'checked' : '' }} disabled class="sr-only peer">
                        <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:bg-orange-500 relative">
                            <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full transition-transform {{ $p['active'] ? 'translate-x-5' : '' }}"></div>
                        </div>
                    </label>
                </div>

                <div class="text-2xl font-bold text-red-600 mb-1">{{ number_format($p['price']) }}đ</div>
                <div class="text-xs text-gray-400 mb-3">Thời hạn: {{ $p['duration'] }}</div>

                <p class="text-sm text-gray-600 mb-4">{{ $p['perk'] }}</p>

                <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                    <span class="text-xs text-gray-500">{{ $p['subscribers'] }} người đang dùng</span>
                    <button type="button" title="Giao diện demo — chưa xử lý"
                            class="text-sm font-medium text-gray-400 px-3 py-1.5 rounded-lg border border-gray-200 cursor-not-allowed">
                        Chỉnh sửa
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endsection