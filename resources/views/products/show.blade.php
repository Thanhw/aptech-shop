@extends('layouts.app')
@section('title', $product->title . ' - Aptech Shop')

@section('content')
    @php
        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN ====
        // Cấu trúc mô phỏng ĐÚNG như Eloquent Review thật (user->name, rating, comment, created_at)
        // để sau này backend chỉ cần thay dòng này bằng $product->reviews()->with('user')->latest()->get()
        // mà không cần sửa gì trong phần HTML bên dưới.
        $demoReviews = collect([
            (object) ['user' => (object) ['name' => 'Ngô Thị Trang'], 'rating' => 5, 'comment' => 'Sản phẩm đúng mô tả, đóng gói cẩn thận, giao nhanh!', 'created_at' => now()->subDays(2)],
            (object) ['user' => (object) ['name' => 'Đoàn Thị Bích Ngọc'], 'rating' => 4, 'comment' => 'Máy còn khá tốt, người bán nhiệt tình.', 'created_at' => now()->subDays(5)],
            (object) ['user' => (object) ['name' => 'Võ Thị Minh Nguyệt'], 'rating' => 5, 'comment' => null, 'created_at' => now()->subDays(7)],
        ]);
        $avgRating = round($demoReviews->avg('rating'), 1);

        // ==== DỮ LIỆU MẪU CHO MỤC ĐÍCH DEMO GIAO DIỆN — KHÔNG PHẢI SỐ LIỆU THẬT ====
        $shopStats = [
            'total_sold'    => 434,
            'rating'        => 4.7,
            'total_reviews' => 375,
            'response_rate' => '91%',
        ];

        $descriptionText = $product->description ?: 'Người bán chưa cập nhật mô tả.';
        $descriptionIsLong = mb_strlen($descriptionText) > 220;

        $demoGradients = [
            'from-blue-400 to-indigo-500', 'from-pink-400 to-rose-500', 'from-emerald-400 to-teal-500',
            'from-amber-400 to-orange-500', 'from-purple-400 to-fuchsia-500',
        ];
        $shopIcon = $product->category->icon ?? '📦';
        $otherShopProducts = [
            ['name' => 'iPhone 12 Pro Max 128GB', 'price' => 9990000, 'time' => '3 giờ trước'],
            ['name' => 'Tai nghe AirPods Pro 2', 'price' => 3490000, 'time' => '3 giờ trước'],
            ['name' => 'Sạc dự phòng Anker 20000mAh', 'price' => 690000, 'time' => '4 giờ trước'],
            ['name' => 'Ốp lưng iPhone chống sốc', 'price' => 150000, 'time' => '5 giờ trước'],
            ['name' => 'Cáp sạc Type-C 2m', 'price' => 90000, 'time' => '1 ngày trước'],
        ];
        $similarProducts = [
            ['name' => 'Samsung Galaxy S22 Ultra 256GB', 'price' => 10900000, 'city' => $product->city ?? 'Hà Nội', 'time' => '9 ngày trước'],
            ['name' => 'Xiaomi Redmi Note 13 Pro', 'price' => 4290000, 'city' => $product->city ?? 'Hà Nội', 'time' => '4 giờ trước'],
            ['name' => 'OPPO Reno 11 5G 256GB', 'price' => 6390000, 'city' => $product->city ?? 'Hà Nội', 'time' => '6 ngày trước'],
            ['name' => 'Vivo V29 8GB/256GB', 'price' => 5990000, 'city' => $product->city ?? 'Hà Nội', 'time' => '3 ngày trước'],
            ['name' => 'realme 12 Pro+ 5G', 'price' => 5290000, 'city' => $product->city ?? 'Hà Nội', 'time' => '2 ngày trước'],
        ];
    @endphp

    <div class="text-sm text-gray-500 mb-4 flex items-center gap-1.5 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-orange-600">Trang chủ</a>
        <span>/</span>
        @if($product->category)
            <a href="{{ route('home', ['category_id' => $product->category->id]) }}" class="hover:text-orange-600">
                {{ $product->category->icon }} {{ $product->category->name }}
            </a>
            <span>/</span>
        @endif
        <span class="text-gray-700 line-clamp-1">{{ $product->title }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                <div class="relative aspect-video">
                    @if($product->images->first())
                        <img src="{{ $product->images->first()->path }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br {{ $product->placeholder_gradient }} flex items-center justify-center text-7xl">
                            {{ $product->category->icon ?? '📦' }}
                        </div>
                    @endif

                    @if($product->isCurrentlyBoosted())
                        <span class="absolute top-3 left-3 bg-orange-500 text-white text-xs font-bold px-2.5 py-1 rounded">TIN ƯU TIÊN</span>
                    @endif
                </div>

                @if($product->images->count() > 1)
                    <div class="flex gap-2 p-3 overflow-x-auto">
                        @foreach($product->images as $img)
                            <img src="{{ $img->path }}" class="w-16 h-16 rounded-lg object-cover border border-gray-200 shrink-0">
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <h1 class="text-xl font-bold text-gray-800 mb-2">{{ $product->title }}</h1>
                <div class="flex items-center gap-2 flex-wrap mb-4">
                    <span @class([
                        'text-xs font-semibold px-2.5 py-1 rounded-full',
                        'bg-green-50 text-green-700' => $product->status === 'active',
                        'bg-amber-50 text-amber-700' => $product->status === 'pending',
                        'bg-indigo-50 text-indigo-700' => $product->status === 'sold',
                        'bg-gray-100 text-gray-500' => !in_array($product->status, ['active', 'pending', 'sold']),
                    ])>
                        {{ $product->status_label }}
                    </span>
                    <span class="text-xs text-gray-400">👁️ {{ $product->views }} lượt xem</span>
                    <span class="text-xs text-gray-400">🕒 {{ $product->created_at->diffForHumans() }}</span>
                    @if($product->city)
                        <span class="text-xs text-gray-400">📍 {{ $product->city }}</span>
                    @endif
                    <span class="text-xs text-amber-600 font-medium">⭐ {{ $avgRating }} ({{ $demoReviews->count() }} đánh giá)</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                    <div class="bg-gray-50 rounded-lg px-3 py-2">
                        <div class="text-gray-400 text-xs mb-0.5">Danh mục</div>
                        <div class="font-medium text-gray-800">{{ $product->category->name ?? '—' }}</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg px-3 py-2">
                        <div class="text-gray-400 text-xs mb-0.5">Tình trạng</div>
                        <div class="font-medium text-gray-800">{{ $product->condition_label }}</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg px-3 py-2">
                        <div class="text-gray-400 text-xs mb-0.5">Hình thức</div>
                        <div class="font-medium text-gray-800">{{ $product->listing_type === 'rent' ? 'Cho thuê' : 'Bán đứt' }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <div class="flex items-center gap-3 pb-4 mb-4 border-b border-gray-100">
                    <span class="w-11 h-11 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shrink-0">
                        {{ mb_strtoupper(mb_substr($product->seller->name ?? '?', 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-semibold text-gray-800 truncate">{{ $product->seller->name ?? 'Người bán' }}</div>
                        <div class="flex items-center gap-3 text-xs text-gray-500 mt-0.5">
                            <span>{{ $shopStats['total_sold'] }} đã bán</span>
                            <span class="text-amber-500 font-medium">⭐ {{ $shopStats['rating'] }} · {{ $shopStats['total_reviews'] }} đánh giá</span>
                            <span class="hidden sm:inline">Phản hồi: {{ $shopStats['response_rate'] }}</span>
                        </div>
                    </div>
                    <a href="{{ route('shop.show', $product->user_id) }}"
                       class="bg-white border border-orange-500 text-orange-600 hover:bg-orange-50 font-semibold text-sm px-4 py-2 rounded-full shrink-0">
                        Xem shop
                    </a>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <div class="text-sm font-semibold text-gray-700">Đánh giá sản phẩm <span class="text-gray-400 font-normal">({{ $demoReviews->count() }})</span></div>
                    <div class="text-sm text-amber-600 font-semibold">⭐ {{ $avgRating }}/5</div>
                </div>

                @auth('api')
                    <div class="mb-5 pb-5 border-b border-gray-100">
                        <div class="flex items-center gap-1 mb-2 text-2xl text-gray-300">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <textarea rows="2" disabled placeholder="Tính năng đánh giá đang được xây dựng..."
                                  class="w-full !border !border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-400 cursor-not-allowed"></textarea>
                        <button type="button" disabled
                                class="mt-2 bg-gray-200 text-gray-400 font-semibold text-sm px-5 py-2 rounded-full cursor-not-allowed">
                            Gửi đánh giá
                        </button>
                    </div>
                @endauth

                @foreach($demoReviews as $review)
                    <div class="flex items-start gap-3 py-3 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                        <span class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0">
                            {{ mb_strtoupper(mb_substr($review->user->name, 0, 1)) }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-gray-800">{{ $review->user->name }}</span>
                                <span class="text-amber-500 text-xs">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                            </div>
                            @if($review->comment)
                                <p class="text-sm text-gray-600 mt-1">{{ $review->comment }}</p>
                            @endif
                            <div class="text-xs text-gray-400 mt-1">{{ $review->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <div class="text-sm font-semibold text-gray-700 mb-3">Mô tả chi tiết</div>
                <div id="desc-text" class="text-sm text-gray-600 leading-relaxed whitespace-pre-line {{ $descriptionIsLong ? 'line-clamp-4' : '' }}">
                    {{ $descriptionText }}
                </div>
                @if($descriptionIsLong)
                    <button type="button" onclick="toggleDescription()" id="desc-toggle-btn"
                            class="mt-2 text-sm font-semibold text-orange-600 hover:underline flex items-center gap-1">
                        Xem thêm
                        <svg id="desc-toggle-icon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                @endif
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-100 p-5 sticky top-20 space-y-5">
                <div>
                    @if($product->hasDiscount())
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-2xl font-bold text-red-600">{{ number_format($product->final_price) }}đ</span>
                            <span class="text-xs font-bold text-white bg-red-500 px-1.5 py-0.5 rounded">-{{ $product->discount_percent }}%</span>
                        </div>
                        <div class="text-sm text-gray-400 line-through">{{ number_format($product->price) }}đ</div>
                    @else
                        <div class="text-2xl font-bold text-red-600">
                            @if($product->listing_type === 'rent')
                                {{ number_format($product->rent_price_per_day) }}đ<span class="text-sm font-normal text-gray-500">/ngày</span>
                            @else
                                {{ number_format($product->price) }}đ
                            @endif
                        </div>
                    @endif
                </div>

                @auth('api')
                    <div class="flex flex-col gap-2">
                        @if($product->listing_type === 'sale' && $product->status === 'active' && $product->user_id !== auth('api')->id())
                            <form action="{{ route('cart.store', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm py-2.5 rounded-full transition-colors">
                                    🛒 Thêm vào giỏ hàng
                                </button>
                            </form>
                        @elseif($product->listing_type === 'rent')
                            <p class="text-xs text-gray-400 text-center py-1">Sản phẩm cho thuê — liên hệ người bán để đặt thuê.</p>
                        @elseif($product->user_id === auth('api')->id())
                            <p class="text-xs text-gray-400 text-center py-1">Đây là sản phẩm của bạn.</p>
                        @else
                            <p class="text-xs text-gray-400 text-center py-1">Sản phẩm hiện không khả dụng để mua.</p>
                        @endif

                        @php($inWishlist = \App\Models\Wishlist::where('user_id', auth('api')->id())->where('product_id', $product->id)->exists())
                        <form action="{{ $inWishlist ? route('wishlist.destroy', $product->id) : route('wishlist.store', $product->id) }}" method="POST">
                            @csrf
                            @if($inWishlist) @method('DELETE') @endif
                            <button type="submit"
                                    class="w-full border {{ $inWishlist ? 'border-red-300 text-red-600 bg-red-50' : 'border-gray-200 text-gray-600' }} font-semibold text-sm py-2.5 rounded-full transition-colors">
                                {{ $inWishlist ? '❤️ Đã yêu thích' : '🤍 Yêu thích' }}
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('login') }}" class="block text-center w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm py-2.5 rounded-full transition-colors">
                            Đăng nhập để mua/lưu tin
                        </a>
                    </div>
                @endauth

                <hr class="border-gray-100">

                <div>
                    <div class="text-xs text-gray-400 mb-2">Người bán</div>
                    <div class="flex items-center gap-3">
                        <span class="w-11 h-11 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shrink-0">
                            {{ mb_strtoupper(mb_substr($product->seller->name ?? '?', 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <div class="font-semibold text-gray-800 text-sm truncate">{{ $product->seller->name ?? '—' }}</div>
                            <div class="text-xs text-gray-400">{{ $product->seller->phone ?? 'Chưa có SĐT' }}</div>
                        </div>
                    </div>

                    @auth('api')
                        <button type="button" onclick="document.getElementById('contact-modal').classList.remove('hidden')"
                                class="mt-4 block text-center w-full bg-white border border-orange-500 text-orange-600 hover:bg-orange-50 font-semibold text-sm py-2.5 rounded-full transition-colors">
                            💬 Liên hệ người bán
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-800">Sản phẩm khác của {{ $product->seller->name ?? 'shop này' }}</h2>
            <button type="button" title="Giao diện demo — chưa xử lý" class="text-sm font-medium text-orange-600 hover:underline">Xem tất cả</button>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($otherShopProducts as $i => $item)
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all cursor-default">
                    <div class="aspect-square bg-gradient-to-br {{ $demoGradients[$i % count($demoGradients)] }} flex items-center justify-center text-3xl">
                        {{ $shopIcon }}
                    </div>
                    <div class="p-3">
                        <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem]">{{ $item['name'] }}</div>
                        <div class="mt-1.5 text-red-600 font-bold text-sm">{{ number_format($item['price']) }}đ</div>
                        <div class="mt-1.5 text-xs text-gray-400">{{ $item['time'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-8 mb-4">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Sản phẩm tương tự</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($similarProducts as $i => $item)
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all cursor-default">
                    <div class="aspect-square bg-gradient-to-br {{ $demoGradients[($i + 2) % count($demoGradients)] }} flex items-center justify-center text-3xl">
                        {{ $product->category->icon ?? '📦' }}
                    </div>
                    <div class="p-3">
                        <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem]">{{ $item['name'] }}</div>
                        <div class="mt-1.5 text-red-600 font-bold text-sm">{{ number_format($item['price']) }}đ</div>
                        <div class="mt-1.5 flex items-center justify-between text-xs text-gray-400">
                            <span>{{ $item['city'] }}</span>
                            <span>{{ $item['time'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @auth('api')
        <div id="contact-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" onclick="document.getElementById('contact-modal').classList.add('hidden')"></div>

            <div class="relative bg-white rounded-xl w-full max-w-md flex flex-col h-[500px] shadow-2xl overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0">
                            {{ mb_strtoupper(mb_substr($product->seller->name ?? '?', 0, 1)) }}
                        </span>
                        <div>
                            <div class="text-sm font-semibold text-gray-800">{{ $product->seller->name ?? 'Người bán' }}</div>
                            <div class="text-xs text-gray-400">Về: {{ $product->title }}</div>
                        </div>
                    </div>
                    <button type="button" onclick="document.getElementById('contact-modal').classList.add('hidden')"
                            class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-400">✕</button>
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-3">
                    <div class="flex justify-start">
                        <div class="max-w-[75%]">
                            <div class="text-sm px-3.5 py-2 rounded-2xl rounded-bl-sm bg-gray-100 text-gray-800">
                                Chào bạn, sản phẩm này vẫn còn hàng nhé! Bạn cần hỗ trợ gì thêm không?
                            </div>
                            <div class="text-[11px] text-gray-400 mt-1">Vừa xong</div>
                        </div>
                    </div>
                </div>

                <div class="p-3 border-t border-gray-100 flex items-center gap-2 shrink-0">
                    <input type="text" disabled placeholder="Tính năng nhắn tin đang được xây dựng..."
                           class="flex-1 !border !border-gray-200 rounded-full px-4 py-2 text-sm bg-gray-50 text-gray-400 cursor-not-allowed">
                    <button type="button" disabled
                            class="bg-gray-200 text-gray-400 font-semibold text-sm px-5 py-2 rounded-full cursor-not-allowed shrink-0">
                        Gửi
                    </button>
                </div>
            </div>
        </div>
    @endauth

    <script>
        function toggleDescription() {
            const text = document.getElementById('desc-text');
            const btn = document.getElementById('desc-toggle-btn');
            const icon = document.getElementById('desc-toggle-icon');
            const collapsed = text.classList.toggle('line-clamp-4');
            btn.firstChild.textContent = collapsed ? 'Xem thêm ' : 'Thu gọn ';
            icon.classList.toggle('rotate-180', !collapsed);
        }
    </script>
@endsection