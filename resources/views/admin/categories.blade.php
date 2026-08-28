@extends('layouts.admin')
@section('title', 'Quản lý danh mục')

@section('admin-content')
    @php
        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI DỮ LIỆU THẬT ====
        $demoCategories = [
            ['icon' => '📱', 'name' => 'Điện thoại & Phụ kiện', 'products' => 412, 'status' => 'active'],
            ['icon' => '💻', 'name' => 'Máy tính & Laptop', 'products' => 198, 'status' => 'active'],
            ['icon' => '🧺', 'name' => 'Gia dụng & Đời sống', 'products' => 156, 'status' => 'active'],
            ['icon' => '⚽', 'name' => 'Thể thao & Du lịch', 'products' => 87, 'status' => 'active'],
            ['icon' => '👔', 'name' => 'Thời trang Nam', 'products' => 356, 'status' => 'active'],
            ['icon' => '👗', 'name' => 'Thời trang Nữ', 'products' => 289, 'status' => 'active'],
            ['icon' => '🎸', 'name' => 'Nhạc cụ', 'products' => 12, 'status' => 'hidden'],
        ];
        $statusLabel = ['active' => 'Đang hiển thị', 'hidden' => 'Đã ẩn'];
        $statusClass = ['active' => 'bg-green-50 text-green-700', 'hidden' => 'bg-gray-100 text-gray-500'];
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h1 class="text-xl font-bold text-gray-800">Danh mục</h1>
        <button type="button" title="Giao diện demo — chưa xử lý"
                class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-full w-fit">
            <span>+</span> Thêm danh mục
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 text-xs bg-gray-50">
                    <th class="px-5 py-3 font-medium">Danh mục</th>
                    <th class="px-5 py-3 font-medium">Số sản phẩm</th>
                    <th class="px-5 py-3 font-medium">Trạng thái</th>
                    <th class="px-5 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($demoCategories as $c)
                    <tr class="border-t border-gray-50">
                        <td class="px-5 py-3 text-gray-800 font-medium">{{ $c['icon'] }} {{ $c['name'] }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $c['products'] }}</td>
                        <td class="px-5 py-3">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusClass[$c['status']] }}">
                                {{ $statusLabel[$c['status']] }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <button type="button" title="Giao diện demo — chưa xử lý"
                                        class="text-sm font-medium text-gray-400 px-3 py-1.5 rounded-lg border border-gray-200 cursor-not-allowed">
                                    Sửa
                                </button>
                                <button type="button" title="Giao diện demo — chưa xử lý"
                                        class="text-sm font-medium text-red-300 px-3 py-1.5 rounded-lg border border-red-100 cursor-not-allowed">
                                    Xóa
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection