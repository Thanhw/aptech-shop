@extends('layouts.app')
@section('title', $store->name . ' - AptechShop')

@section('content')
<div class="bg-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('stores.index') }}" class="hover:text-orange-600">Cửa hàng</a>
            <span>/</span>
            <span class="text-gray-800 truncate">{{ $store->name }}</span>
        </nav>

        @php
        $owner = $store->user;
        $sellerProfile = $owner->sellerProfile ?? null;
        $ratingAvg = $store->rating_avg ?? 0;
        $ratingCount = $store->rating_count ?? 0;
        $totalSold = $store->total_sales ?? 0;
        $joinedDate = $owner->created_at->format('m/Y');
        $followersCount = $store->followers_count ?? 0;

        // Kiểm tra user hiện tại đã follow chưa
        $isFollowing = false;
        if (Auth::check()) {
        $isFollowing = \App\Models\StoreFollow::where('user_id', Auth::id())
        ->where('store_id', $store->id)
        ->exists();
        }

        $reviews = \App\Models\Review::with('user')
        ->where('seller_id', $owner->id)
        ->where('status', 'published')
        ->latest()
        ->take(10)
        ->get();
        @endphp

        {{-- ==================== STORE HEADER ==================== --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">

            {{-- Banner --}}
            <div class="h-40 sm:h-52 bg-gradient-to-r from-orange-400 via-orange-500 to-amber-500 relative overflow-hidden">
                @if($store->banner)
                <img src="{{ asset('storage/' . $store->banner) }}"
                    alt="{{ $store->name }}"
                    class="w-full h-full object-cover">
                @endif

                @if($owner && $owner->hasActiveVip())
                <span class="absolute top-4 right-4 bg-white/95 backdrop-blur text-amber-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                    ⭐ Cửa hàng VIP
                </span>
                @endif
            </div>

            {{-- Store Info --}}
            <div class="px-6 pb-6 pt-6">
                {{-- Logo + Name --}}
                <div class="flex flex-col sm:flex-row items-start gap-4 -mt-12 relative z-10">

                    {{-- Logo --}}
                    <div class="w-24 h-24 rounded-2xl bg-white border-4 border-white shadow-xl flex items-center justify-center overflow-hidden shrink-0">
                        @if($store->logo)
                        <img src="{{ asset('storage/' . $store->logo) }}"
                            alt="{{ $store->name }}"
                            class="w-full h-full object-cover">
                        @else
                        <span class="text-orange-500 font-bold text-3xl">
                            {{ mb_strtoupper(mb_substr($store->name ?? 'S', 0, 1)) }}
                        </span>
                        @endif
                    </div>

                    {{-- Name + Actions --}}
                    <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:min-h-[6rem]">
                        <div class="pt-2 sm:pt-0">
                            <h1 class="text-2xl font-bold text-gray-800">{{ $store->name }}</h1>

                            <div class="flex items-center gap-2 mt-1 text-sm">
                                @if($owner)
                                <a href="{{ route('profile.public', $owner->id) }}"
                                    class="text-gray-500 hover:text-orange-600 font-medium">
                                    {{ $owner->display_name }}
                                </a>
                                @endif

                                @if($sellerProfile && $sellerProfile->seller_status === 'active')
                                <span class="inline-flex items-center gap-1 text-xs text-green-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    Đang hoạt động
                                </span>
                                @endif
                            </div>

                            {{-- Rating --}}
                            <div class="flex items-center gap-2 mt-1.5">
                                <div class="flex">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="text-sm {{ $i <= round($ratingAvg) ? 'text-yellow-500' : 'text-gray-300' }}">★</span>
                                        @endfor
                                </div>
                                <span class="text-sm font-semibold text-gray-800">{{ number_format($ratingAvg, 1) }}</span>
                                <span class="text-xs text-gray-500">({{ $ratingCount }} đánh giá)</span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex gap-2 shrink-0 sm:pt-6">
                            @auth
                            @if($owner && Auth::id() !== $owner->id)
                            {{-- Nút Theo dõi / Đã theo dõi --}}
                            @if($isFollowing)
                            <form action="{{ route('stores.unfollow', $store) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-5 py-2.5 rounded-lg text-sm font-semibold bg-gray-100 text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                                    </svg>
                                    Đã theo dõi
                                </button>
                            </form>
                            @else
                            <form action="{{ route('stores.follow', $store) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="px-5 py-2.5 rounded-lg text-sm font-semibold border-2 border-orange-500 text-orange-600 hover:bg-orange-50 transition-colors flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                    Theo dõi
                                </button>
                            </form>
                            @endif

                            {{-- Nút Chat --}}
                            @php
                            $firstProductId = $products->first()?->id;
                            @endphp
                            @if($firstProductId)
                            <a href="{{ route('messages.start', $firstProductId) }}"
                                class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-lg text-sm font-semibold transition-colors">
                                💬 Chat ngay
                            </a>
                            @endif
                            @else
                            <a href="{{ route('seller.dashboard') }}"
                                class="px-5 py-2.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-semibold transition-colors">
                                Quản lý shop
                            </a>
                            @endif
                            @else
                            <a href="{{ route('login') }}"
                                class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-lg text-sm font-semibold transition-colors">
                                Đăng nhập để theo dõi
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6">
                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                        <div class="text-2xl font-bold text-gray-800">{{ $products->total() }}</div>
                        <div class="text-xs text-gray-500 mt-1">Sản phẩm</div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                        <div class="text-2xl font-bold text-gray-800">{{ number_format($totalSold) }}</div>
                        <div class="text-xs text-gray-500 mt-1">Đã bán</div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                        <div class="text-2xl font-bold text-gray-800">{{ number_format($ratingAvg, 1) }}</div>
                        <div class="text-xs text-gray-500 mt-1">Đánh giá</div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                        <div class="text-2xl font-bold text-gray-800">{{ number_format($followersCount) }}</div>
                        <div class="text-xs text-gray-500 mt-1">Theo dõi</div>
                    </div>
                </div>

                {{-- Description --}}
                @if($sellerProfile && $sellerProfile->bio)
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-2">Giới thiệu cửa hàng</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $sellerProfile->bio }}</p>
                </div>
                @endif

                {{-- Contact Info --}}
                @if($owner && ($owner->phone || $owner->email))
                <div class="mt-6 pt-6 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    @if($owner->phone)
                    <div>
                        <div class="text-gray-500 text-xs uppercase tracking-wide mb-1">Điện thoại</div>
                        <div class="font-medium text-gray-800">{{ $owner->phone }}</div>
                    </div>
                    @endif
                    @if($owner->email)
                    <div>
                        <div class="text-gray-500 text-xs uppercase tracking-wide mb-1">Email</div>
                        <div class="font-medium text-gray-800 break-all">{{ $owner->email }}</div>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Joined --}}
                <div class="mt-6 pt-6 border-t border-gray-100 text-xs text-gray-500">
                    Tham gia từ {{ $joinedDate }}
                </div>
            </div>
        </div>

        {{-- ==================== TABS ==================== --}}
        <div class="flex gap-6 border-b border-gray-200 mb-5">
            <button type="button" onclick="showShopTab('store')" id="tab-btn-store"
                class="pb-3 text-sm font-semibold border-b-2 border-orange-500 text-gray-800 transition-colors">
                Sản phẩm ({{ $products->total() }})
            </button>
            <button type="button" onclick="showShopTab('rating')" id="tab-btn-rating"
                class="pb-3 text-sm font-semibold border-b-2 border-transparent text-gray-400 hover:text-gray-600 transition-colors">
                Đánh giá ({{ $ratingCount }})
            </button>
        </div>

        {{-- ==================== TAB: SẢN PHẨM ==================== --}}
        <div id="tab-panel-store">
            @if($products->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 py-16 text-center">
                <p class="text-gray-500 mb-2">Cửa hàng chưa có sản phẩm nào đang bán.</p>
                <a href="{{ route('stores.index') }}" class="text-orange-600 hover:underline text-sm">
                    Khám phá cửa hàng khác
                </a>
            </div>
            @else
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($products as $product)
                <a href="{{ route('products.show', $product->id) }}"
                    class="group bg-white rounded-xl border 
                                  {{ $product->is_currently_boosted ? 'border-orange-300 shadow-md' : 'border-gray-200' }} 
                                  overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all">
                    <div class="relative aspect-square bg-gray-100">
                        @if($product->images->first())
                        <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                            alt="{{ $product->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                            loading="lazy">
                        @else
                        <div class="w-full h-full flex items-center justify-center text-gray-300">Không có ảnh</div>
                        @endif

                        @if($product->is_currently_boosted)
                        <span class="absolute top-2 left-2 bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">
                            ƯU TIÊN
                        </span>
                        @endif

                        @if($product->condition_type === 'new')
                        <span class="absolute top-2 right-2 bg-green-600 text-white text-[10px] font-bold px-2 py-0.5 rounded">MỚI</span>
                        @elseif($product->condition_type === 'like_new')
                        <span class="absolute top-2 right-2 bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded">NHƯ MỚI</span>
                        @elseif($product->condition_type === 'used_good')
                        <span class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-2 py-0.5 rounded">TỐT</span>
                        @elseif($product->condition_type === 'used_fair')
                        <span class="absolute top-2 right-2 bg-orange-600 text-white text-[10px] font-bold px-2 py-0.5 rounded">KHÁ</span>
                        @endif
                    </div>

                    <div class="p-3">
                        <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600 transition-colors">
                            {{ $product->title }}
                        </div>
                        <div class="mt-1.5 text-red-600 font-bold text-sm">
                            {{ number_format($product->price, 0, ',', '.') }}đ
                            @if($product->original_price && $product->original_price > $product->price)
                            <span class="text-xs font-normal text-gray-400 line-through ml-1">
                                {{ number_format($product->original_price, 0, ',', '.') }}đ
                            </span>
                            @endif
                        </div>
                        <div class="mt-1 text-xs text-gray-400 truncate">
                            {{ $product->location_province ?? 'Chưa xác định' }}
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $products->appends(request()->query())->links() }}
            </div>
            @endif
        </div>

        {{-- ==================== TAB: ĐÁNH GIÁ ==================== --}}
        <div id="tab-panel-rating" class="hidden">
            @if($reviews->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 py-16 text-center">
                <p class="text-gray-500">Cửa hàng chưa có đánh giá nào.</p>
            </div>
            @else
            {{-- Rating Summary --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-4">
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    <div class="text-center sm:border-r sm:border-gray-100 sm:pr-6">
                        <div class="text-5xl font-bold text-gray-800">{{ number_format($ratingAvg, 1) }}</div>
                        <div class="flex justify-center mt-2">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="text-lg {{ $i <= round($ratingAvg) ? 'text-yellow-500' : 'text-gray-300' }}">★</span>
                                @endfor
                        </div>
                        <div class="text-sm text-gray-500 mt-1">{{ $ratingCount }} đánh giá</div>
                    </div>

                    <div class="flex-1 w-full space-y-2">
                        @for($star = 5; $star >= 1; $star--)
                        @php
                        $count = $reviews->where('rating', $star)->count();
                        $percent = $reviews->count() > 0 ? ($count / $reviews->count()) * 100 : 0;
                        @endphp
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-12 text-gray-600 shrink-0">{{ $star }} sao</span>
                            <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-yellow-500 transition-all" style="width: {{ $percent }}%"></div>
                            </div>
                            <span class="w-8 text-right text-gray-500 shrink-0">{{ $count }}</span>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- Reviews List --}}
            <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">
                @foreach($reviews as $review)
                <div class="p-5">
                    <div class="flex items-start gap-3">
                        {{-- Avatar --}}
                        <a href="{{ route('profile.public', $review->user_id) }}"
                            class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold shrink-0 hover:ring-2 hover:ring-orange-300 transition-all overflow-hidden">
                            @if($review->user && $review->user->avatar)
                            <img src="{{ asset('storage/' . $review->user->avatar) }}"
                                alt="{{ $review->user->display_name }}"
                                class="w-full h-full object-cover">
                            @else
                            {{ mb_strtoupper(mb_substr($review->user->username ?? 'U', 0, 1)) }}
                            @endif
                        </a>

                        <div class="flex-1 min-w-0">
                            {{-- User name + badges --}}
                            <div class="flex items-center gap-2 flex-wrap">
                                <a href="{{ route('profile.public', $review->user_id) }}"
                                    class="font-medium text-gray-800 hover:text-orange-600 transition-colors">
                                    {{ $review->user->display_name ?? 'Người dùng' }}
                                </a>

                                @if($review->user && $review->user->hasActiveVip())
                                <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full">VIP</span>
                                @endif

                                @if($review->order_item_id)
                                <span class="bg-green-100 text-green-700 text-[10px] font-medium px-2 py-0.5 rounded-full">
                                    Đã mua hàng
                                </span>
                                @endif
                            </div>

                            {{-- Rating + time --}}
                            <div class="flex items-center gap-2 text-xs mt-1">
                                <div class="flex">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $review->rating ? 'text-yellow-500' : 'text-gray-300' }}">★</span>
                                        @endfor
                                </div>
                                <span class="text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                            </div>

                            {{-- Comment --}}
                            @if($review->comment)
                            <p class="text-sm text-gray-600 mt-2 leading-relaxed">{{ $review->comment }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ==================== JAVASCRIPT ==================== --}}
<script>
    function showShopTab(tab) {
        const isStore = tab === 'store';

        document.getElementById('tab-panel-store').classList.toggle('hidden', !isStore);
        document.getElementById('tab-panel-rating').classList.toggle('hidden', isStore);

        const btnStore = document.getElementById('tab-btn-store');
        const btnRating = document.getElementById('tab-btn-rating');

        btnStore.classList.toggle('border-orange-500', isStore);
        btnStore.classList.toggle('text-gray-800', isStore);
        btnStore.classList.toggle('border-transparent', !isStore);
        btnStore.classList.toggle('text-gray-400', !isStore);

        btnRating.classList.toggle('border-orange-500', !isStore);
        btnRating.classList.toggle('text-gray-800', !isStore);
        btnRating.classList.toggle('border-transparent', isStore);
        btnRating.classList.toggle('text-gray-400', isStore);
    }
</script>
@endsection