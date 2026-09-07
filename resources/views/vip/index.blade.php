@extends('layouts.app')
@section('title', 'Nâng cấp VIP')

@section('content')
    @php
        $currentUser = Auth::user();
        $isSeller = $currentUser->sellerProfile && $currentUser->sellerProfile->seller_status === 'active';
        $wallet = $currentUser->wallet;
        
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
        
        $activeVip = $currentUser->vipSubscriptions()
            ->with('package')
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->first();
    @endphp

    <div class="max-w-6xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                <span>✅</span> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                <span>⚠️</span> {{ session('error') }}
            </div>
        @endif

        {{-- Banner --}}
        <div class="relative overflow-hidden bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500 rounded-2xl p-8 mb-8 text-center">
            <div class="pointer-events-none absolute -left-8 top-4 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute right-4 -bottom-8 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute left-10 bottom-2 text-5xl opacity-20">⭐</div>
            <div class="pointer-events-none absolute right-10 top-2 text-5xl opacity-20">⭐</div>
            
            <div class="relative">
                <div class="text-5xl mb-3">⭐</div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-2">
                    {{ $isSeller ? 'Nâng cấp Người bán VIP' : 'Nâng cấp Thành viên VIP' }}
                </h1>
                <p class="text-white/90 text-sm sm:text-base">
                    {{ $isSeller ? 'Bán nhanh hơn, tiếp cận nhiều khách hàng hơn' : 'Trải nghiệm mua sắm ưu tiên, nhiều đặc quyền hơn' }}
                </p>
            </div>
        </div>

        {{-- Trạng thái VIP + Số dư ví --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-100 p-5 flex items-center gap-4">
                <span class="w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-lg shrink-0">
                    {{ mb_strtoupper(mb_substr($currentUser->username ?? 'U', 0, 1)) }}
                </span>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-gray-800">{{ $currentUser->username }}</div>
                    @if($activeVip)
                        <div class="text-xs text-amber-600 font-medium">
                            ⭐ VIP {{ $activeVip->package->name }} — đến {{ $activeVip->end_date->format('d/m/Y') }}
                        </div>
                    @else
                        <div class="text-xs text-gray-400">Chưa nâng cấp VIP</div>
                    @endif
                </div>
                @if($activeVip)
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 shrink-0">
                        Đang hoạt động
                    </span>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-5 flex items-center justify-between">
                <div>
                    <div class="text-xs text-gray-400 mb-1">Số dư ví</div>
                    <div class="text-xl font-bold text-gray-800">{{ number_format($wallet->balance ?? 0, 0, ',', '.') }}đ</div>
                </div>
                <a href="{{ route('wallet.deposit') }}" class="text-sm text-orange-500 hover:text-orange-600 font-medium">
                    Nạp tiền →
                </a>
            </div>
        </div>

        {{-- Quyền lợi --}}
        <div class="bg-white rounded-xl border border-gray-100 p-6 mb-8">
            <div class="text-base font-bold text-gray-800 mb-5">Quyền lợi khi nâng cấp</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($perks as $perk)
                    <div class="flex items-start gap-3 text-sm text-gray-700">
                        <span class="w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $perk }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Gói VIP --}}
        <div class="mb-8">
            <div class="text-base font-bold text-gray-800 mb-5">Chọn gói phù hợp</div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @foreach($packages as $package)
                    @php
                        $isPopular = $package->duration_days === 30;
                        $isBestValue = $package->duration_days === 365;
                    @endphp
                    
                    <div @class([
                        'relative bg-white rounded-2xl border-2 p-6 flex flex-col transition-all hover:shadow-lg',
                        'border-orange-400 shadow-md' => $isPopular,
                        'border-green-400' => $isBestValue,
                        'border-gray-200' => !$isPopular && !$isBestValue,
                    ])>
                        @if($isPopular)
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-orange-500 text-white text-xs font-bold px-4 py-1 rounded-full shadow">
                                PHỔ BIẾN NHẤT
                            </span>
                        @endif
                        
                        @if($isBestValue)
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-green-500 text-white text-xs font-bold px-4 py-1 rounded-full shadow">
                                TIẾT KIỆM NHẤT
                            </span>
                        @endif

                        <div class="text-center mb-5">
                            <div class="text-sm font-semibold text-gray-500 uppercase tracking-wide">{{ $package->name }}</div>
                            <div class="text-4xl font-bold text-gray-800 mt-2">
                                {{ number_format($package->price, 0, ',', '.') }}đ
                            </div>
                            <div class="text-xs text-gray-400 mt-1">
                                Thời hạn {{ $package->duration_days }} ngày
                            </div>
                        </div>

                        <div class="space-y-2.5 mb-6 flex-1">
                            @if($package->boost_products_limit > 0)
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <span class="text-green-500">✓</span>
                                    <span>🚀 Ưu tiên {{ $package->boost_products_limit }} sản phẩm</span>
                                </div>
                            @endif
                            @if($package->featured_products_limit > 0)
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <span class="text-green-500">✓</span>
                                    <span>⭐ Nổi bật {{ $package->featured_products_limit }} sản phẩm</span>
                                </div>
                            @endif
                            @if($package->description)
                                <div class="text-xs text-gray-400 mt-3 pt-3 border-t border-gray-100">
                                    {{ $package->description }}
                                </div>
                            @endif
                        </div>

                        <form action="{{ route('vip.purchase', $package->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    @class([
                                        'w-full font-semibold text-sm py-3 rounded-full transition-all',
                                        'bg-orange-500 hover:bg-orange-600 text-white shadow-md' => $isPopular,
                                        'bg-green-500 hover:bg-green-600 text-white shadow-md' => $isBestValue,
                                        'bg-gray-100 hover:bg-gray-200 text-gray-700' => !$isPopular && !$isBestValue,
                                    ])
                                    onclick="return confirm('Xác nhận mua gói {{ $package->name }} với giá {{ number_format($package->price, 0, ',', '.') }}đ?');">
                                {{ $activeVip ? 'Gia hạn ngay' : 'Đăng ký ngay' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="text-xs text-gray-400 text-center">
            * Thanh toán sẽ được trừ trực tiếp từ số dư ví của bạn.
        </p>
    </div>
@endsection