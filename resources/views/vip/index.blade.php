@extends('layouts.app')

@section('title', 'Nâng cấp VIP')

@section('content')

    @php
        $isSeller = $user->role === 'seller';

        // =========================
        // QUYỀN LỢI VIP
        // =========================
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

        // =========================
        // CÁC GÓI VIP
        // =========================
        $packages = [
            [
                'name' => 'Tuần',
                'price' => 49000,
                'duration' => '7 ngày',
                'popular' => false,
            ],
            [
                'name' => 'Tháng',
                'price' => 149000,
                'duration' => '30 ngày',
                'popular' => true,
            ],
            [
                'name' => 'Quý',
                'price' => 349000,
                'duration' => '90 ngày',
                'popular' => false,
            ],
        ];
    @endphp

    <div class="max-w-5xl mx-auto">

        {{-- =========================
             BANNER
        ========================== --}}
        <div class="relative overflow-hidden bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500 rounded-2xl p-8 mb-6 text-center">

            <div class="pointer-events-none absolute -left-8 top-4 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>

            <div class="pointer-events-none absolute right-4 -bottom-8 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>

            <div class="relative">

                <div class="text-4xl mb-2">
                    ⭐
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-2">
                    {{ $isSeller ? 'Nâng cấp Người bán VIP' : 'Nâng cấp Thành viên VIP' }}
                </h1>

                <p class="text-white/90 text-sm sm:text-base">
                    {{ $isSeller
                        ? 'Bán nhanh hơn, tiếp cận nhiều khách hàng hơn'
                        : 'Trải nghiệm mua sắm ưu tiên, nhiều đặc quyền hơn'
                    }}
                </p>

            </div>
        </div>


        {{-- =========================
             TRẠNG THÁI VIP
        ========================== --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5 mb-6 flex items-center justify-between flex-wrap gap-3">

            <div class="flex items-center gap-3">

                <span class="w-11 h-11 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shrink-0">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>

                <div>

                    <div class="text-sm font-semibold text-gray-800">
                        {{ $user->name }}
                    </div>

                    @if($user->hasActiveVip())

                        <div class="text-xs text-amber-600 font-medium">
                            ⭐ Đang là thành viên VIP —
                            hết hạn {{ $user->vip_expires_at->format('d/m/Y') }}
                        </div>

                    @else

                        <div class="text-xs text-gray-400">
                            Chưa nâng cấp VIP
                        </div>

                    @endif

                </div>

            </div>

            @if($user->hasActiveVip())

                <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-amber-50 text-amber-700">
                    Đang hoạt động
                </span>

            @endif

        </div>


        {{-- =========================
             THÔNG BÁO SUCCESS / ERROR
        ========================== --}}
        @if(session('success'))

            <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-6 text-sm">
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-sm">
                {{ session('error') }}
            </div>

        @endif


        {{-- =========================
             QUYỀN LỢI VIP
        ========================== --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5 mb-6">

            <div class="text-sm font-semibold text-gray-700 mb-4">
                Quyền lợi khi nâng cấp
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                @foreach($perks as $perk)

                    <div class="flex items-start gap-2 text-sm text-gray-700">

                        <span class="text-green-500 mt-0.5">
                            ✓
                        </span>

                        <span>
                            {{ $perk }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>


        {{-- =========================
             GÓI VIP
        ========================== --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            @foreach($packages as $p)

                <div
                    @class([
                        'relative bg-white rounded-xl border p-6 flex flex-col',
                        'border-orange-400 shadow-lg' => $p['popular'],
                        'border-gray-100' => !$p['popular'],
                    ])
                >

                    {{-- NHÃN PHỔ BIẾN --}}
                    @if($p['popular'])

                        <span class="absolute -top-3 left-1/2 -translate-x-1/2
                            bg-orange-500 text-white text-xs font-bold
                            px-3 py-1 rounded-full">

                            PHỔ BIẾN NHẤT

                        </span>

                    @endif


                    {{-- =========================
                         TÊN + GIÁ
                    ========================== --}}
                    <div class="text-center mb-4">

                        <div class="text-sm font-semibold text-gray-500">
                            Gói {{ $p['name'] }}
                        </div>


                        @if($p['popular'])

                            {{-- Giá gốc --}}
                            <div class="text-sm text-gray-400 line-through mt-2">
                                {{ number_format($p['price']) }}đ
                            </div>

                            {{-- Giá dùng thử --}}
                            <div class="text-3xl font-bold text-orange-500 mt-1">
                                0đ
                            </div>

                            <div class="text-xs text-green-600 font-semibold mt-1">
                                Dùng thử miễn phí 7 ngày
                            </div>

                            <div class="text-xs text-gray-400 mt-1">
                                Sau thời gian dùng thử: {{ number_format($p['price']) }}đ / {{ $p['duration'] }}
                            </div>

                        @else

                            <div class="text-3xl font-bold text-gray-800 mt-1">
                                {{ number_format($p['price']) }}đ
                            </div>

                            <div class="text-xs text-gray-400 mt-1">
                                Thời hạn {{ $p['duration'] }}
                            </div>

                        @endif

                    </div>


                    {{-- =========================
                         QUYỀN LỢI
                    ========================== --}}
                    <ul class="text-sm text-gray-600 space-y-2 mb-6 flex-1">

                        @foreach(array_slice($perks, 0, 3) as $perk)

                            <li class="flex items-start gap-2">

                                <span class="text-green-500 mt-0.5">
                                    ✓
                                </span>

                                <span>
                                    {{ preg_replace('/^[^\s]+\s/', '', $perk) }}
                                </span>

                            </li>

                        @endforeach

                    </ul>


                    {{-- =========================
                         NÚT ĐĂNG KÝ NGAY
                         CẢ 3 GÓI ĐỀU CÓ
                    ========================== --}}
                    @if($user->hasActiveVip())

                        <button
                            type="button"
                            disabled
                            class="w-full font-semibold text-sm py-2.5 rounded-full
                                   bg-gray-100 text-gray-400 cursor-not-allowed"
                        >
                            Đang sử dụng VIP
                        </button>

                    @else

                        <form
                            action="{{ route('vip.subscribe') }}"
                            method="POST"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="package"
                                value="{{ strtolower($p['name']) }}"
                            >

                            <button
                                type="submit"
                                class="w-full font-semibold text-sm py-2.5 rounded-full
                                       bg-orange-500 text-white
                                       hover:bg-orange-600 transition"
                            >
                                Đăng ký ngay
                            </button>

                        </form>


                        {{-- =========================
                             CHỈ GÓI THÁNG CÓ DÙNG THỬ
                        ========================== --}}
                        @if($p['popular'])

                            <form
                                action="{{ route('vip.trial') }}"
                                method="POST"
                                class="mt-2"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="w-full font-semibold text-sm py-2.5 rounded-full
                                           bg-green-500 text-white
                                           hover:bg-green-600 transition"
                                >
                                    🎁 Dùng thử 7 ngày
                                </button>

                            </form>

                        @endif

                    @endif

                </div>

            @endforeach

        </div>


        {{-- =========================
             GHI CHÚ
        ========================== --}}
        <p class="text-xs text-gray-400 text-center mt-6">
            * Thanh toán hiện đang ở chế độ DEMO. Bạn có thể nhập thông tin thẻ giả để thử quy trình thanh toán.
        </p>

    </div>

@endsection