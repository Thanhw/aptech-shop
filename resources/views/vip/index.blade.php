@extends('layouts.app')
@section('title', 'Nâng cấp VIP')

@section('content')
    @php
        $isSeller = $user->role === 'seller';

        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI DỮ LIỆU THẬT ====
        $sellerPerks = [
            '🚀 Ưu tiên hiển thị sản phẩm lên đầu trang tìm kiếm',
            '🏷️ Huy hiệu "Người bán VIP" trên mọi tin đăng',
            '💸 Giảm phí hoa hồng mỗi đơn hàng',
            '📊 Mở khóa báo cáo thống kê nâng cao',
            '🎧 Hỗ trợ khách hàng ưu tiên 24/7',
        ];
        $buyerPerks = [
            '🔔 Nhận thông báo sớm tin đăng mới theo sở thích',
            '🏷️ Huy hiệu "Thành viên VIP" khi liên hệ người bán',
            '🎁 Ưu đãi giảm giá độc quyền hàng tháng',
            '🚫 Trải nghiệm không quảng cáo',
            '🎧 Hỗ trợ khách hàng ưu tiên 24/7',
        ];
        $perks = $isSeller ? $sellerPerks : $buyerPerks;

        $packages = [
            ['name' => 'Tuần', 'price' => 49000, 'duration' => '7 ngày', 'popular' => false],
            ['name' => 'Tháng', 'price' => 149000, 'duration' => '30 ngày', 'popular' => true],
            ['name' => 'Quý', 'price' => 349000, 'duration' => '90 ngày', 'popular' => false],
        ];
    @endphp

    <div class="max-w-5xl mx-auto">
        {{-- Banner --}}
        <div class="relative overflow-hidden bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500 rounded-2xl p-8 mb-6 text-center">
            <div class="pointer-events-none absolute -left-8 top-4 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute right-4 -bottom-8 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>
            <div class="relative">
                <div class="text-4xl mb-2">⭐</div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-2">
                    {{ $isSeller ? 'Nâng cấp Người bán VIP' : 'Nâng cấp Thành viên VIP' }}
                </h1>
                <p class="text-white/90 text-sm sm:text-base">
                    {{ $isSeller ? 'Bán nhanh hơn, tiếp cận nhiều khách hàng hơn' : 'Trải nghiệm mua sắm ưu tiên, nhiều đặc quyền hơn' }}
                </p>
            </div>
        </div>

        {{-- Trạng thái VIP hiện tại (dữ liệu thật) --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5 mb-6 flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <span class="w-11 h-11 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shrink-0">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <div>
                    <div class="text-sm font-semibold text-gray-800">{{ $user->name }}</div>
                    @if($user->hasActiveVip())
                        <div class="text-xs text-amber-600 font-medium">⭐ Đang là thành viên VIP — hết hạn {{ $user->vip_expires_at->format('d/m/Y') }}</div>
                    @else
                        <div class="text-xs text-gray-400">Chưa nâng cấp VIP</div>
                    @endif
                </div>
            </div>
            @if($user->hasActiveVip())
                <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-amber-50 text-amber-700">Đang hoạt động</span>
            @endif
        </div>

        {{-- Quyền lợi --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5 mb-6">
            <div class="text-sm font-semibold text-gray-700 mb-4">Quyền lợi khi nâng cấp</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($perks as $perk)
                    <div class="flex items-start gap-2 text-sm text-gray-700">
                        <span class="text-green-500 mt-0.5">✓</span>
                        <span>{{ $perk }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Gói VIP --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach($packages as $p)
                <div @class([
                    'relative bg-white rounded-xl border p-6 flex flex-col',
                    'border-orange-400 shadow-lg' => $p['popular'],
                    'border-gray-100' => !$p['popular'],
                ])>
                    @if($p['popular'])
                        <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                            PHỔ BIẾN NHẤT
                        </span>
                    @endif

                    <div class="text-center mb-4">
                        <div class="text-sm font-semibold text-gray-500">Gói {{ $p['name'] }}</div>
                        <div class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($p['price']) }}đ</div>
                        <div class="text-xs text-gray-400 mt-1">Thời hạn {{ $p['duration'] }}</div>
                    </div>

                    <ul class="text-sm text-gray-600 space-y-2 mb-6 flex-1">
                        @foreach(array_slice($perks, 0, 3) as $perk)
                            <li class="flex items-start gap-2">
                                <span class="text-green-500 mt-0.5">✓</span>
                                <span>{{ preg_replace('/^[^\s]+\s/', '', $perk) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <button type="button" title="Giao diện demo — chưa xử lý"
                            @class([
                                'w-full font-semibold text-sm py-2.5 rounded-full cursor-not-allowed',
                                'bg-orange-500 text-white' => $p['popular'],
                                'bg-gray-100 text-gray-500' => !$p['popular'],
                            ])>
                        Đăng ký ngay
                    </button>
                </div>
            @endforeach
        </div>

        <p class="text-xs text-gray-400 text-center mt-6">
            * Tính năng thanh toán gói VIP đang được xây dựng, đây là giao diện minh họa.
        </p>
    </div>
@endsection