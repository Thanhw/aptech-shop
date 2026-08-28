@extends('layouts.app')
@section('title', $user->name . ' - Cửa hàng')

@section('content')
    @php
        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI SỐ LIỆU THẬT ====
        $shopStats = [
            'rating'         => 4.7,
            'total_reviews'  => 375,
            'total_sold'     => 434,
            'followers'      => 10625,
            'response_rate'  => '91%',
            'response_time'  => 'trong vài phút',
            'joined'         => '10 năm 5 tháng',
            'intro'          => 'Chuyên đồ điện tử, điện thoại, laptop cũ chính hãng — cam kết đúng mô tả, hỗ trợ đổi trả trong 7 ngày.',
        ];
        $demoTags = [
            'Giao tiếp lịch sự, thân thiện (97)', 'Đáng tin cậy (76)', 'Mô tả sản phẩm đúng (67)',
            'Sản phẩm giá tốt (52)', 'Chất lượng sản phẩm tốt (47)', 'Đúng hẹn (35)',
        ];
        $demoReviews = [
            ['name' => 'Tâm', 'rating' => 4, 'comment' => 'Đóng gói kỹ, giao dịch nhanh gọn.', 'time' => '2 tháng trước'],
            ['name' => 'Nguyễn Vy', 'rating' => 5, 'comment' => 'Sản phẩm đúng như mô tả, shop tư vấn nhiệt tình.', 'time' => '4 tháng trước'],
            ['name' => 'Viên Trung Hợp', 'rating' => 5, 'comment' => 'Ok đc á, sẽ ủng hộ tiếp.', 'time' => '5 tháng trước'],
        ];
    @endphp

    <div class="bg-white rounded-xl border border-gray-100 p-6 mb-5">
        <div class="flex flex-col sm:flex-row sm:items-start gap-4">
            <span class="w-16 h-16 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-2xl shrink-0">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </span>

            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="text-xl font-bold text-gray-800">Cửa hàng {{ $user->name }}</h1>
                </div>
                <div class="text-xs text-green-600 flex items-center gap-1 mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Đang hoạt động
                </div>

                <div class="flex items-center gap-2 mt-2">
                    <span class="font-bold text-gray-800">{{ $shopStats['rating'] }}</span>
                    <span class="text-amber-400 text-sm">
                        {{ str_repeat('★', round($shopStats['rating'])) }}{{ str_repeat('☆', 5 - round($shopStats['rating'])) }}
                    </span>
                    <span class="text-sm text-orange-600">({{ $shopStats['total_reviews'] }} đánh giá)</span>
                </div>

                @if($user->address)
                    <div class="text-sm text-gray-500 mt-1.5">📍 {{ $user->address }}</div>
                @endif
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="button" title="Giao diện demo — chưa xử lý"
                        class="border border-gray-300 text-gray-700 font-semibold text-sm px-4 py-2 rounded-full hover:bg-gray-50">
                    + Theo dõi
                </button>
                @if($user->phone)
                    <a href="tel:{{ $user->phone }}"
                       class="bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2 rounded-full">
                        📞 Hiện số điện thoại
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mt-6 pt-5 border-t border-gray-100 text-sm">
            <div>
                <div class="text-gray-400 text-xs">Sản phẩm</div>
                <div class="font-bold text-gray-800">{{ $products->total() }}</div>
            </div>
            <div>
                <div class="text-gray-400 text-xs">Đã bán</div>
                <div class="font-bold text-gray-800">{{ $shopStats['total_sold'] }}</div>
            </div>
            <div>
                <div class="text-gray-400 text-xs">Người theo dõi</div>
                <div class="font-bold text-gray-800">{{ number_format($shopStats['followers']) }}</div>
            </div>
            <div>
                <div class="text-gray-400 text-xs">Phản hồi chat</div>
                <div class="font-bold text-gray-800">{{ $shopStats['response_rate'] }}</div>
            </div>
            <div>
                <div class="text-gray-400 text-xs">Tham gia</div>
                <div class="font-bold text-gray-800">{{ $shopStats['joined'] }}</div>
            </div>
        </div>
    </div>

    {{-- Tabs: Cửa hàng / Đánh giá (không có tab Hoạt động) --}}
    <div class="flex gap-6 border-b border-gray-200 mb-5">
        <button type="button" onclick="showShopTab('store')" id="tab-btn-store"
                class="pb-3 text-sm font-semibold border-b-2 border-orange-500 text-gray-800">
            Cửa hàng
        </button>
        <button type="button" onclick="showShopTab('rating')" id="tab-btn-rating"
                class="pb-3 text-sm font-semibold border-b-2 border-transparent text-gray-400 hover:text-gray-600">
            Đánh giá
        </button>
    </div>

    {{-- Tab: Cửa hàng --}}
    <div id="tab-panel-store">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <div class="text-sm font-semibold text-gray-700 mb-3">Giới thiệu</div>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $shopStats['intro'] }}</p>
                @if($user->address)
                    <div class="text-sm text-gray-500 mt-3">📍 {{ $user->address }}</div>
                @endif
                @if($user->phone)
                    <div class="text-sm text-gray-500 mt-1.5">📞 {{ $user->phone }}</div>
                @endif
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <div class="text-sm font-semibold text-gray-700 mb-3">Chính sách cửa hàng</div>
                <p class="text-sm text-gray-400">Chưa có chính sách cửa hàng.</p>
            </div>
        </div>

        <div class="text-lg font-bold text-gray-800 mb-4">Sản phẩm đang bán</div>
        @if($products->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
                Shop chưa có sản phẩm nào đang bán.
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($products as $product)
                    <a href="{{ route('products.show', $product->id) }}"
                       class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all">
                        <div class="aspect-square bg-gray-100">
                            @if($product->images->first())
                                <img src="{{ $product->images->first()->path }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br {{ $product->placeholder_gradient }} flex items-center justify-center text-3xl">
                                    {{ $product->category->icon ?? '📦' }}
                                </div>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem]">{{ $product->title }}</div>
                            <div class="mt-1.5 text-red-600 font-bold text-sm">
                                @if($product->listing_type === 'rent')
                                    {{ number_format($product->rent_price_per_day) }}đ/ngày
                                @else
                                    {{ number_format($product->final_price ?? $product->price) }}đ
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-6">{{ $products->links() }}</div>
        @endif
    </div>

    {{-- Tab: Đánh giá (demo) --}}
    <div id="tab-panel-rating" class="hidden">
        <div class="bg-white rounded-xl border border-gray-100 p-6 mb-5 text-center">
            <div class="text-3xl font-bold text-gray-800">{{ $shopStats['rating'] }}</div>
            <div class="text-amber-400 text-xl mt-1">
                {{ str_repeat('★', round($shopStats['rating'])) }}{{ str_repeat('☆', 5 - round($shopStats['rating'])) }}
            </div>
            <div class="flex flex-wrap justify-center gap-2 mt-4">
                @foreach($demoTags as $tag)
                    <span class="text-xs bg-gray-100 text-gray-600 px-3 py-1.5 rounded-full">{{ $tag }}</span>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 divide-y divide-gray-50">
            @foreach($demoReviews as $review)
                <div class="p-5">
                    <div class="flex items-center gap-3 mb-1.5">
                        <span class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0">
                            {{ mb_strtoupper(mb_substr($review['name'], 0, 1)) }}
                        </span>
                        <div>
                            <div class="text-sm font-semibold text-gray-800">{{ $review['name'] }}</div>
                            <div class="text-xs text-amber-500">
                                {{ str_repeat('★', $review['rating']) }}{{ str_repeat('☆', 5 - $review['rating']) }}
                                <span class="text-gray-400 ml-1">· {{ $review['time'] }}</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mt-2">{{ $review['comment'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        function showShopTab(tab) {
            const isStore = tab === 'store';
            document.getElementById('tab-panel-store').classList.toggle('hidden', !isStore);
            document.getElementById('tab-panel-rating').classList.toggle('hidden', isStore);

            document.getElementById('tab-btn-store').classList.toggle('border-orange-500', isStore);
            document.getElementById('tab-btn-store').classList.toggle('text-gray-800', isStore);
            document.getElementById('tab-btn-store').classList.toggle('border-transparent', !isStore);
            document.getElementById('tab-btn-store').classList.toggle('text-gray-400', !isStore);

            document.getElementById('tab-btn-rating').classList.toggle('border-orange-500', !isStore);
            document.getElementById('tab-btn-rating').classList.toggle('text-gray-800', !isStore);
            document.getElementById('tab-btn-rating').classList.toggle('border-transparent', isStore);
            document.getElementById('tab-btn-rating').classList.toggle('text-gray-400', isStore);
        }
    </script>
@endsection