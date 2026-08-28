@extends('layouts.app')
@section('title', 'Quản lý sản phẩm - Kênh người bán')

@section('content')
    @php
        $allProducts = [
            ['title' => 'iPhone 13 Pro Max 256GB cũ đẹp', 'price' => 15500000, 'discount' => null, 'status' => 'active', 'views' => 198, 'time' => '1 ngày trước', 'icon' => '📱', 'gradient' => 'from-blue-400 to-indigo-500'],
            ['title' => 'MacBook Air M1 2020 8GB/256GB', 'price' => 16500000, 'discount' => 10, 'status' => 'active', 'views' => 142, 'time' => '1 ngày trước', 'icon' => '💻', 'gradient' => 'from-cyan-400 to-blue-500'],
            ['title' => 'Samsung Galaxy S22 Ultra', 'price' => 11200000, 'discount' => null, 'status' => 'pending', 'views' => 0, 'time' => '2 giờ trước', 'icon' => '📱', 'gradient' => 'from-emerald-400 to-teal-500'],
            ['title' => 'Laptop Dell XPS 13 i7', 'price' => 18900000, 'discount' => 5, 'status' => 'active', 'views' => 87, 'time' => '3 ngày trước', 'icon' => '💻', 'gradient' => 'from-purple-400 to-fuchsia-500'],
            ['title' => 'Áo khoác jean nam size L', 'price' => 180000, 'discount' => null, 'status' => 'sold', 'views' => 64, 'time' => '5 ngày trước', 'icon' => '👕', 'gradient' => 'from-amber-400 to-orange-500'],
            ['title' => 'Giày sneaker nam Adidas', 'price' => 550000, 'discount' => null, 'status' => 'hidden', 'views' => 21, 'time' => '1 tuần trước', 'icon' => '👟', 'gradient' => 'from-red-400 to-pink-500'],
        ];

        $statusLabel = ['active' => 'Đang hiển thị', 'pending' => 'Chờ duyệt', 'sold' => 'Đã bán', 'hidden' => 'Đã ẩn'];
        $statusClass = [
            'active'  => 'bg-green-50 text-green-700',
            'pending' => 'bg-amber-50 text-amber-700',
            'sold'    => 'bg-indigo-50 text-indigo-700',
            'hidden'  => 'bg-gray-100 text-gray-500',
        ];

        $currentTab = request('status', '');
        $products = $currentTab
            ? array_values(array_filter($allProducts, fn($p) => $p['status'] === $currentTab))
            : $allProducts;

        $stats = [
            'total'   => count($allProducts),
            'active'  => count(array_filter($allProducts, fn($p) => $p['status'] === 'active')),
            'pending' => count(array_filter($allProducts, fn($p) => $p['status'] === 'pending')),
            'sold'    => count(array_filter($allProducts, fn($p) => $p['status'] === 'sold')),
        ];
    @endphp

    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <h1 class="text-xl font-bold text-gray-800">Quản lý sản phẩm</h1>
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-full transition-colors w-fit">
                    <span>+</span> Đăng sản phẩm mới
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">Tổng tin đăng</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-2xl font-bold text-green-600">{{ $stats['active'] }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">Đang hiển thị</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-2xl font-bold text-amber-600">{{ $stats['pending'] }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">Chờ duyệt</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4">
                    <div class="text-2xl font-bold text-indigo-600">{{ $stats['sold'] }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">Đã bán</div>
                </div>
            </div>

            <div class="flex gap-2 overflow-x-auto pb-1 mb-4">
                @php $tabs = ['' => 'Tất cả', 'active' => 'Đang hiển thị', 'pending' => 'Chờ duyệt', 'sold' => 'Đã bán', 'hidden' => 'Đã ẩn']; @endphp
                @foreach($tabs as $value => $label)
                    <a href="{{ route('products.my', $value ? ['status' => $value] : []) }}"
                       class="shrink-0 px-4 py-1.5 rounded-full text-sm font-medium border
                              {{ $currentTab === $value ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-700 border-gray-200 hover:border-orange-400' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                @forelse($products as $p)
                    <div class="flex items-center gap-4 p-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                        <div class="w-16 h-16 rounded-lg bg-gradient-to-br {{ $p['gradient'] }} shrink-0 flex items-center justify-center text-2xl">
                            {{ $p['icon'] }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $p['title'] }}</div>
                            <div class="flex items-center gap-2 mt-1">
                                @if($p['discount'])
                                    <span class="text-red-600 font-bold text-sm">{{ number_format($p['price'] * (100 - $p['discount']) / 100) }}đ</span>
                                    <span class="text-gray-400 text-xs line-through">{{ number_format($p['price']) }}đ</span>
                                    <span class="text-[11px] font-bold text-white bg-red-500 px-1.5 py-0.5 rounded">-{{ $p['discount'] }}%</span>
                                @else
                                    <span class="text-red-600 font-bold text-sm">{{ number_format($p['price']) }}đ</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400 mt-1">👁️ {{ $p['views'] }} lượt xem · {{ $p['time'] }}</div>
                        </div>

                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0 {{ $statusClass[$p['status']] }}">
                            {{ $statusLabel[$p['status']] }}
                        </span>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" title="Giao diện demo — chưa xử lý"
                                    class="text-sm font-medium text-gray-400 px-3 py-1.5 rounded-lg border border-gray-200 cursor-not-allowed">
                                Sửa
                            </button>
                            <button type="button" title="Giao diện demo — chưa xử lý"
                                    class="text-sm font-medium text-red-300 px-3 py-1.5 rounded-lg border border-red-100 cursor-not-allowed">
                                Xóa
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="py-16 text-center text-gray-500">Không có sản phẩm nào ở trạng thái này.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection