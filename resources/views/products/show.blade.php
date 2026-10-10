@extends('layouts.app')
@section('title', $product->title)

@section('content')
<div class="bg-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Trang chủ</a>
            <span>/</span>
            @if($product->category)
            <a href="{{ route('categories.show', $product->category) }}" class="hover:text-orange-600">{{ $product->category->name }}</a>
            <span>/</span>
            @endif
            <span class="text-gray-800 truncate">{{ Str::limit($product->title, 50) }}</span>
        </nav>


        {{-- ==================== KHUNG CHÍNH ==================== --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">

                {{-- LEFT: ẢNH SẢN PHẨM --}}
                <div class="p-6 border-r border-gray-100">
                    {{-- Ảnh chính --}}
                    <div class="relative aspect-square bg-gray-50 rounded-xl overflow-hidden mb-4">
                        @if($product->images->first())
                        <img id="main-image"
                            src="{{ asset('storage/' . $product->images->first()->path) }}"
                            alt="{{ $product->title }}"
                            class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center text-gray-300 text-6xl">
                            📦
                        </div>
                        @endif

                        {{-- Badges --}}
                        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                            @if($product->is_currently_boosted)
                            <span class="bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                                🚀 ƯU TIÊN
                            </span>
                            @endif
                            @if($product->condition_type === 'new')
                            <span class="bg-green-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">MỚI</span>
                            @elseif($product->condition_type === 'like_new')
                            <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">NHƯ MỚI</span>
                            @elseif($product->condition_type === 'used_good')
                            <span class="bg-yellow-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">TỐT</span>
                            @elseif($product->condition_type === 'used_fair')
                            <span class="bg-orange-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">KHÁ</span>
                            @endif
                        </div>

                        {{-- Wishlist button - Toggle --}}
                        @auth
                        @php
                        $isWishlisted = \App\Models\Wishlist::where('user_id', Auth::id())
                        ->where('product_id', $product->id)
                        ->exists();
                        @endphp
                        <button type="button"
                            onclick="toggleWishlist(this)"
                            data-product-id="{{ $product->id }}"
                            data-wishlisted="{{ $isWishlisted ? 'true' : 'false' }}"
                            class="absolute top-3 right-3 w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-lg hover:bg-pink-50 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 transition-all wishlist-icon {{ $isWishlisted ? 'text-red-500 scale-110' : 'text-gray-400' }}"
                                fill="{{ $isWishlisted ? 'currentColor' : 'none' }}"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                        @else
                        <a href="{{ route('login') }}"
                            class="absolute top-3 right-3 w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-lg hover:bg-pink-50 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </a>
                        @endauth
                    </div>

                    {{-- Ảnh thumbnails --}}
                    @if($product->images->count() > 1)
                    <div class="grid grid-cols-5 gap-2">
                        @foreach($product->images as $image)
                        <button onclick="document.getElementById('main-image').src = '{{ asset('storage/' . $image->path) }}'"
                            class="aspect-square rounded-lg overflow-hidden border-2 transition-all
                                               {{ $image->is_primary ? 'border-orange-500' : 'border-gray-200 hover:border-orange-300' }}">
                            <img src="{{ asset('storage/' . $image->path) }}"
                                alt="{{ $image->alt_text }}"
                                class="w-full h-full object-cover">
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- RIGHT: THÔNG TIN SẢN PHẨM --}}
                <div class="p-6">
                    {{-- Tiêu đề --}}
                    <h1 class="text-2xl font-bold text-gray-800 mb-3">{{ $product->title }}</h1>

                    {{-- Đánh giá + lượt xem --}}
                    <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                        <div class="flex items-center gap-1">
                            <span class="text-yellow-500">★</span>
                            <span class="font-medium text-gray-700">{{ number_format($product->reviews->avg('rating') ?? 0, 1) }}</span>
                            <span>({{ $product->reviews->count() }} đánh giá)</span>
                        </div>
                        <span>•</span>
                        <span>{{ $product->views }} lượt xem</span>
                        <span>•</span>
                        <span>{{ $product->created_at->diffForHumans() }}</span>
                    </div>

                    {{-- Giá --}}
                    <div class="bg-orange-50 rounded-xl p-4 mb-5">
                        <div class="flex items-baseline gap-3">
                            <span class="text-3xl font-bold text-red-600">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                            @if($product->original_price && $product->original_price > $product->price)
                            <span class="text-lg text-gray-400 line-through">{{ number_format($product->original_price, 0, ',', '.') }}đ</span>
                            <span class="text-sm font-bold text-green-600 bg-green-50 px-2 py-1 rounded">
                                -{{ round((1 - $product->price / $product->original_price) * 100) }}%
                            </span>
                            @endif
                        </div>
                    </div>

                    {{-- Thông tin chi tiết --}}
                    <div class="space-y-3 mb-5">
                        <div class="flex items-center gap-3 text-sm">
                            <span class="text-gray-500 w-32">Tình trạng:</span>
                            <span class="font-medium text-gray-800">
                                @if($product->condition_type === 'new') Mới
                                @elseif($product->condition_type === 'like_new') Như mới
                                @elseif($product->condition_type === 'used_good') Đã dùng - Tốt
                                @elseif($product->condition_type === 'used_fair') Đã dùng - Khá
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="text-gray-500 w-32">Hình thức:</span>
                            <span class="font-medium text-gray-800">
                                {{ $product->listing_type === 'negotiable' ? 'Có thể thương lượng' : 'Giá cố định' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="text-gray-500 w-32">Số lượng:</span>
                            <span class="font-medium text-gray-800">Còn {{ $product->quantity }} sản phẩm</span>
                        </div>
                        <div class="flex items-start gap-3 text-sm">
                            <span class="text-gray-500 w-32 shrink-0">Khu vực:</span>
                            <span class="font-medium text-gray-800">
                                {{ $product->location_ward }}, {{ $product->location_district }}, {{ $product->location_province }}
                            </span>
                        </div>
                        @if($product->warranty_info)
                        <div class="flex items-center gap-3 text-sm">
                            <span class="text-gray-500 w-32">Bảo hành:</span>
                            <span class="font-medium text-gray-800">{{ $product->warranty_info }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Nút hành động --}}
                    @auth
                    @if(auth()->id() !== $product->seller_id)
                    <div class="flex gap-3 mb-4">
                        <form action="{{ route('cart.store', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="buy_now" value="1">
                            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl transition-colors">
                                ⚡ Mua ngay
                            </button>
                        </form>
                        <form action="{{ route('cart.store', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition-colors">
                                🛒 Thêm vào giỏ
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="flex gap-3 mb-4">
                        <a href="{{ route('seller.products.edit', $product->id) }}"
                            class="flex-1 text-center bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 rounded-xl transition-colors">
                            ✏️ Chỉnh sửa
                        </a>
                    </div>
                    @endif
                    @else
                    <div class="flex gap-3 mb-4">
                        <a href="{{ route('login') }}" class="flex-1 text-center bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl transition-colors">
                            ⚡ Mua ngay
                        </a>
                        <a href="{{ route('login') }}" class="flex-1 text-center bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition-colors">
                            🛒 Thêm vào giỏ
                        </a>
                    </div>
                    @endauth

                    {{-- Thông tin người bán --}}
                    <div class="border-t border-gray-100 pt-4">
                        <div class="flex items-center gap-3">

                            {{-- ✅ BỌC AVATAR + TÊN TRONG LINK ĐẾN SHOP --}}
                            @if($product->store)
                            <a href="{{ route('stores.show', $product->store) }}" class="flex items-center gap-3 flex-1 min-w-0 group">
                                {{-- Avatar --}}
                                <div class="w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-lg shrink-0 group-hover:ring-2 group-hover:ring-orange-300 transition-all">
                                    @if($product->seller && $product->seller->avatar)
                                    <img src="{{ asset('storage/' . $product->seller->avatar) }}"
                                        alt="{{ $product->seller->username }}"
                                        class="w-full h-full rounded-full object-cover">
                                    @else
                                    {{ mb_strtoupper(mb_substr($product->seller->username ?? 'U', 0, 1)) }}
                                    @endif
                                </div>

                                {{-- Tên + Shop --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-gray-800 group-hover:text-orange-600 transition-colors truncate">
                                            {{ $product->seller->username ?? 'Người bán' }}
                                        </span>
                                        @if($product->seller && $product->seller->hasActiveVip())
                                        <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0">⭐ VIP</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-orange-600 group-hover:text-orange-700 truncate">
                                        🏪 {{ $product->store->name }}
                                    </div>
                                </div>
                            </a>
                            @else
                            {{-- Nếu không có shop → link đến profile public --}}
                            <a href="{{ route('profile.public', $product->seller_id) }}" class="flex items-center gap-3 flex-1 min-w-0 group">
                                <div class="w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-lg shrink-0 group-hover:ring-2 group-hover:ring-orange-300 transition-all">
                                    @if($product->seller && $product->seller->avatar)
                                    <img src="{{ asset('storage/' . $product->seller->avatar) }}"
                                        alt="{{ $product->seller->username }}"
                                        class="w-full h-full rounded-full object-cover">
                                    @else
                                    {{ mb_strtoupper(mb_substr($product->seller->username ?? 'U', 0, 1)) }}
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-gray-800 group-hover:text-orange-600 transition-colors truncate">
                                            {{ $product->seller->username ?? 'Người bán' }}
                                        </span>
                                        @if($product->seller && $product->seller->hasActiveVip())
                                        <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0">⭐ VIP</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        Người bán cá nhân
                                    </div>
                                </div>
                            </a>
                            @endif

                            {{-- Nút Chat (không bọc trong link shop) --}}
                            @auth
                            @if(auth()->id() !== $product->seller_id)
                            <a href="{{ route('messages.start', $product->id) }}"
                                class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold rounded-lg transition-colors shrink-0">
                                💬 Chat
                            </a>
                            @endif
                            @else
                            <a href="{{ route('login') }}"
                                class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold rounded-lg transition-colors shrink-0">
                                💬 Chat
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==================== MÔ TẢ SẢN PHẨM ==================== --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">
                📄 Mô tả sản phẩm
            </h2>
            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $product->description ?? 'Không có mô tả chi tiết.' }}
            </div>

            {{-- Video --}}
            @if($product->video_url)
            <div class="mt-5 pt-5 border-t border-gray-100">
                <h3 class="font-semibold text-gray-800 mb-3">🎥 Video sản phẩm</h3>
                <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden">
                    <iframe src="{{ $product->video_url }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
            @endif

            {{-- Thông số --}}
            @if($product->weight || $product->dimensions)
            <div class="mt-5 pt-5 border-t border-gray-100">
                <h3 class="font-semibold text-gray-800 mb-3">📏 Thông số</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    @if($product->weight)
                    <div>
                        <span class="text-gray-500">Khối lượng:</span>
                        <span class="font-medium">{{ $product->weight }} kg</span>
                    </div>
                    @endif
                    @if($product->dimensions)
                    <div>
                        <span class="text-gray-500">Kích thước:</span>
                        <span class="font-medium">{{ $product->dimensions }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        {{-- ==================== ĐÁNH GIÁ ==================== --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">
                ⭐ Đánh giá sản phẩm
                @php
                $publishedReviews = $product->publishedReviews()->with('user')->latest()->get();
                @endphp
                @if($publishedReviews->count() > 0)
                <span class="text-sm font-normal text-gray-500">({{ $publishedReviews->count() }})</span>
                @endif
            </h2>

            {{-- ✅ FORM ĐÁNH GIÁ (chỉ hiện khi user đã mua) --}}
            @auth
            @if($canReview)
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-5 mb-6">
                <div class="flex items-center gap-2 mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-semibold text-orange-800">
                        Bạn đã mua sản phẩm này - Hãy chia sẻ đánh giá!
                    </span>
                </div>

                <form action="{{ route('reviews.store', $product->id) }}" method="POST" id="review-form">
                    @csrf
                    <input type="hidden" name="order_item_id" value="{{ $reviewableOrderItem->id }}">

                    {{-- Rating stars --}}
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Đánh giá của bạn:</label>
                        <div class="flex items-center gap-1" id="star-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button"
                                onclick="setRating({{ $i }})"
                                data-rating="{{ $i }}"
                                class="star-btn text-3xl text-gray-300 hover:text-yellow-400 transition-colors">
                                ★
                                </button>
                                @endfor
                                <span id="rating-text" class="ml-3 text-sm text-gray-500">Chọn số sao</span>
                        </div>
                        <input type="hidden" name="rating" id="rating-input" required>
                        @error('rating')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Comment --}}
                    <div class="mb-3">
                        <textarea name="comment" rows="3"
                            placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500"></textarea>
                    </div>

                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-6 py-2.5 rounded-lg transition-colors">
                        Gửi đánh giá
                    </button>
                </form>
            </div>
            @endif
            @endauth

            {{-- DANH SÁCH ĐÁNH GIÁ --}}
            @if($publishedReviews->count() > 0)
            {{-- Rating tổng --}}
            <div class="flex items-center gap-6 mb-6 p-4 bg-gray-50 rounded-xl">
                <div class="text-center">
                    <div class="text-4xl font-bold text-gray-800">
                        {{ number_format($publishedReviews->avg('rating'), 1) }}
                    </div>
                    <div class="text-yellow-500 text-lg">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= round($publishedReviews->avg('rating')) ? '★' : '☆' }}
                            @endfor
                            </div>
                            <div class="text-xs text-gray-500 mt-1">{{ $publishedReviews->count() }} đánh giá</div>
                    </div>

                    <div class="flex-1 space-y-1">
                        @for($star = 5; $star >= 1; $star--)
                        @php
                        $count = $publishedReviews->where('rating', $star)->count();
                        $percent = $publishedReviews->count() > 0 ? ($count / $publishedReviews->count()) * 100 : 0;
                        @endphp
                        <div class="flex items-center gap-2 text-sm">
                            <span class="w-8 text-gray-600">{{ $star }}★</span>
                            <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-yellow-500 transition-all" style="width: {{ $percent }}%"></div>
                            </div>
                            <span class="w-8 text-right text-gray-500">{{ $count }}</span>
                        </div>
                        @endfor
                    </div>
                </div>

                {{-- Danh sách đánh giá --}}
                <div class="space-y-4">
                    @foreach($publishedReviews as $review)
                    <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                        <div class="flex items-start gap-3 mb-2">
                            {{-- ✅ Avatar có thể click --}}
                            <a href="{{ route('profile.public', $review->user_id) }}"
                                class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shrink-0 hover:ring-2 hover:ring-orange-300 transition-all overflow-hidden">
                                @if($review->user->avatar)
                                <img src="{{ asset('storage/' . $review->user->avatar) }}"
                                    alt="{{ $review->user->username }}"
                                    class="w-full h-full object-cover">
                                @else
                                {{ mb_strtoupper(mb_substr($review->user->username ?? 'U', 0, 1)) }}
                                @endif
                            </a>

                            <div class="flex-1 min-w-0">
                                {{-- ✅ Tên user có thể click --}}
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="{{ route('profile.public', $review->user_id) }}"
                                        class="font-medium text-gray-800 hover:text-orange-600 transition-colors">
                                        {{ $review->user->username ?? 'Người dùng' }}
                                    </a>

                                    {{-- Badge VIP --}}
                                    @if($review->user->hasActiveVip())
                                    <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        ⭐ VIP
                                    </span>
                                    @endif

                                    {{-- Badge Người bán --}}
                                    @if($review->user->sellerProfile && $review->user->sellerProfile->seller_status === 'active')
                                    <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        🏪 Người bán
                                    </span>
                                    @endif

                                    {{-- ✅ Badge "Đã mua hàng" --}}
                                    @if($review->order_item_id)
                                    <span class="bg-green-100 text-green-700 text-[10px] font-medium px-2 py-0.5 rounded-full flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Đã mua hàng
                                    </span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 text-xs mt-0.5">
                                    <span class="text-yellow-500">
                                        @for($i = 1; $i <= 5; $i++)
                                            {{ $i <= $review->rating ? '★' : '☆' }}
                                            @endfor
                                            </span>
                                            <span class="text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        @if($review->comment)
                        <p class="text-sm text-gray-600 ml-13 leading-relaxed">{{ $review->comment }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                {{-- Chưa có đánh giá --}}
                <div class="text-center py-12">
                    <div class="text-5xl mb-3 text-gray-300">⭐</div>
                    <p class="text-gray-500 font-medium mb-1">Chưa có đánh giá nào</p>
                    <p class="text-sm text-gray-400">
                        @auth
                        @if($canReview)
                        Hãy là người đầu tiên đánh giá sản phẩm này!
                        @else
                        Chỉ người đã mua hàng mới có thể đánh giá
                        @endif
                        @else
                        <a href="{{ route('login') }}" class="text-orange-600 hover:underline">Đăng nhập</a> để đánh giá sản phẩm
                        @endauth
                    </p>
                </div>
                @endif
            </div>

            {{-- ==================== JAVASCRIPT: RATING STARS ==================== --}}
            <script>
                let currentRating = 0;

                function setRating(rating) {
                    currentRating = rating;
                    document.getElementById('rating-input').value = rating;

                    document.querySelectorAll('.star-btn').forEach(btn => {
                        const btnRating = parseInt(btn.dataset.rating);
                        if (btnRating <= rating) {
                            btn.classList.remove('text-gray-300');
                            btn.classList.add('text-yellow-400');
                        } else {
                            btn.classList.remove('text-yellow-400');
                            btn.classList.add('text-gray-300');
                        }
                    });

                    const texts = ['', 'Rất tệ', 'Tệ', 'Bình thường', 'Tốt', 'Xuất sắc'];
                    document.getElementById('rating-text').textContent = texts[rating];
                }

                // Hover effect
                document.querySelectorAll('.star-btn').forEach(btn => {
                    btn.addEventListener('mouseenter', function() {
                        const rating = parseInt(this.dataset.rating);
                        document.querySelectorAll('.star-btn').forEach(b => {
                            const btnRating = parseInt(b.dataset.rating);
                            if (btnRating <= rating) {
                                b.classList.add('text-yellow-400');
                                b.classList.remove('text-gray-300');
                            } else {
                                b.classList.remove('text-yellow-400');
                                b.classList.add('text-gray-300');
                            }
                        });
                    });
                });

                // Reset on mouse leave
                document.getElementById('star-rating')?.addEventListener('mouseleave', function() {
                    document.querySelectorAll('.star-btn').forEach(btn => {
                        const btnRating = parseInt(btn.dataset.rating);
                        if (btnRating <= currentRating) {
                            btn.classList.add('text-yellow-400');
                            btn.classList.remove('text-gray-300');
                        } else {
                            btn.classList.remove('text-yellow-400');
                            btn.classList.add('text-gray-300');
                        }
                    });
                });
            </script>

            {{-- ==================== SẢN PHẨM LIÊN QUAN ==================== --}}
            @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800">📦 Sản phẩm liên quan</h2>
                    <a href="{{ route('categories.show', $product->category_id) }}" class="text-sm text-orange-600 hover:text-orange-700 font-medium">
                        Xem tất cả →
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                    @foreach($relatedProducts as $related)
                    <a href="{{ route('products.show', $related->id) }}"
                        class="group bg-white rounded-lg border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all">
                        <div class="relative aspect-square bg-gray-100 overflow-hidden">
                            @if($related->images->first())
                            <img src="{{ asset('storage/' . $related->images->first()->path) }}"
                                alt="{{ $related->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">📦</div>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600">
                                {{ $related->title }}
                            </div>
                            <div class="mt-1.5 text-red-600 font-bold text-sm">
                                {{ number_format($related->price, 0, ',', '.') }}đ
                            </div>
                            <div class="mt-1 text-xs text-gray-400 truncate">
                                {{ $related->location_province }}
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ==================== SẢN PHẨM CÙNG NGƯỜI BÁN ==================== --}}
            @if(isset($sellerProducts) && $sellerProducts->count() > 0)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mt-6">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800">
                        🏪 Sản phẩm khác của {{ $product->seller->username }}
                    </h2>
                    @if($product->store)
                    <a href="{{ route('stores.show', $product->store) }}" class="text-sm text-orange-600 hover:text-orange-700 font-medium">
                        Xem shop →
                    </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                    @foreach($sellerProducts as $sp)
                    <a href="{{ route('products.show', $sp->id) }}"
                        class="group bg-white rounded-lg border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all">
                        <div class="relative aspect-square bg-gray-100 overflow-hidden">
                            @if($sp->images->first())
                            <img src="{{ asset('storage/' . $sp->images->first()->path) }}"
                                alt="{{ $sp->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">📦</div>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600">
                                {{ $sp->title }}
                            </div>
                            <div class="mt-1.5 text-red-600 font-bold text-sm">
                                {{ number_format($sp->price, 0, ',', '.') }}đ
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>
    @endsection


    {{-- ==================== WISHLIST TOGGLE ==================== --}}
    <script>
        function toggleWishlist(button) {
            const productId = button.dataset.productId;
            const icon = button.querySelector('.wishlist-icon');

            button.disabled = true;

            fetch(`/wishlist/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => {
                    if (response.status === 401) {
                        window.location.href = '{{ route('login') }}';
                        return;
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data) return;

                    if (data.status === 'added') {
                        // Đã thêm → Đỏ
                        icon.classList.remove('text-gray-400');
                        icon.classList.add('text-red-500', 'scale-110');
                        icon.setAttribute('fill', 'currentColor');
                        button.dataset.wishlisted = 'true';

                        // Hiệu ứng nảy
                        icon.style.transform = 'scale(1.3)';
                        setTimeout(() => icon.style.transform = 'scale(1.1)', 150);
                    } else {
                        // Đã xóa → Xám
                        icon.classList.add('text-gray-400');
                        icon.classList.remove('text-red-500', 'scale-110');
                        icon.setAttribute('fill', 'none');
                        button.dataset.wishlisted = 'false';
                    }
                })
                .catch(err => console.error('Error:', err))
                .finally(() => button.disabled = false);
        }
    </script>