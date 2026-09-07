@extends('layouts.app')
@section('title', $store->name)

@section('content')
@php
$user = $store->user;
$sellerProfile = $user->sellerProfile ?? null;
$ratingAvg = $store->rating_avg ?? 0;
$ratingCount = $store->rating_count ?? 0;
$totalSold = $store->total_sales ?? 0;
$joinedDate = $user->created_at->format('m/Y');

$reviews = \App\Models\Review::with('user')
->where('seller_id', $user->id)
->where('status', 'published')
->latest()
->take(10)
->get();
@endphp

<div class="bg-white rounded-xl border border-gray-100 p-6 mb-5">
    <div class="flex flex-col sm:flex-row sm:items-start gap-4">
        <span class="w-16 h-16 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-2xl shrink-0">
            {{ mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1)) }}
        </span>

        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
                <h1 class="text-xl font-bold text-gray-800">
                    {{ $store->name ?? 'Cửa hàng ' . $user->username }}
                </h1>
            </div>
            <div class="text-xs text-green-600 flex items-center gap-1 mt-0.5">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                @if($sellerProfile && $sellerProfile->seller_status === 'active')
                Đang hoạt động
                @else
                Không hoạt động
                @endif
            </div>

            <div class="flex items-center gap-2 mt-2">
                <span class="font-bold text-gray-800">{{ number_format($ratingAvg, 1) }}</span>
                <span class="text-amber-400 text-sm">
                    {{ str_repeat('★', round($ratingAvg)) }}{{ str_repeat('☆', 5 - round($ratingAvg)) }}
                </span>
                <span class="text-sm text-orange-600">({{ $ratingCount }} đánh giá)</span>
            </div>

            @if($sellerProfile && $sellerProfile->bio)
            <div class="text-sm text-gray-500 mt-1.5">📝 {{ $sellerProfile->bio }}</div>
            @endif
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @auth
            @if($user && Auth::id() !== $user->id)
            @php
            $firstProductId = $products->first()?->id;
            @endphp
            @if($firstProductId)
            <a href="{{ route('messages.start', $firstProductId) }}"
                class="bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2 rounded-full">
                💬 Chat với shop
            </a>
            @endif
            @endif
            @else
            <a href="{{ route('login') }}"
                class="bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2 rounded-full">
                💬 Chat với shop
            </a>
            @endauth
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-5 border-t border-gray-100 text-sm">
        <div>
            <div class="text-gray-400 text-xs">Sản phẩm</div>
            <div class="font-bold text-gray-800">{{ $products->total() }}</div>
        </div>
        <div>
            <div class="text-gray-400 text-xs">Đã bán</div>
            <div class="font-bold text-gray-800">{{ $totalSold }}</div>
        </div>
        <div>
            <div class="text-gray-400 text-xs">Đánh giá</div>
            <div class="font-bold text-gray-800">{{ $ratingCount }}</div>
        </div>
        <div>
            <div class="text-gray-400 text-xs">Tham gia</div>
            <div class="font-bold text-gray-800">{{ $joinedDate }}</div>
        </div>
    </div>
</div>

{{-- Tabs: Cửa hàng / Đánh giá --}}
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
            <p class="text-sm text-gray-600 leading-relaxed">
                {{ $sellerProfile->bio ?? 'Chưa có giới thiệu.' }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <div class="text-sm font-semibold text-gray-700 mb-3">Thông tin liên hệ</div>
            @if($user->phone)
            <div class="text-sm text-gray-600 mt-1">📞 {{ $user->phone }}</div>
            @endif
            @if($user->email)
            <div class="text-sm text-gray-600 mt-1">✉️ {{ $user->email }}</div>
            @endif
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
            class="group bg-white rounded-xl border 
              {{ $product->is_currently_boosted ? 'border-orange-300' : 'border-gray-100' }} 
              overflow-hidden hover:shadow-lg transition-all">
            <div class="relative aspect-square bg-gray-100">
                @if($product->images->first())
                <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                    alt="{{ $product->title }}"
                    class="w-full h-full object-cover"
                    loading="lazy">
                @else
                <div class="w-full h-full flex items-center justify-center text-4xl">📦</div>
                @endif

                {{-- Badge ưu tiên --}}
                @if($product->is_currently_boosted)
                <span class="absolute top-2 left-2 bg-orange-500 text-white text-[11px] font-bold px-2 py-0.5 rounded shadow">
                    🔥 ƯU TIÊN
                </span>
                @endif
            </div>

            <div class="p-3">
                <div class="text-sm text-gray-800 font-medium line-clamp-2 min-h-[2.5rem] group-hover:text-orange-600">
                    {{ $product->title }}
                </div>
                <div class="mt-1.5 text-red-600 font-bold">
                    {{ number_format($product->price, 0, ',', '.') }}đ
                </div>
                @if($product->original_price && $product->original_price > $product->price)
                <div class="text-xs text-gray-400 line-through">
                    {{ number_format($product->original_price, 0, ',', '.') }}đ
                </div>
                @endif
                <div class="mt-1.5 flex items-center justify-between text-xs text-gray-400">
                    <span class="truncate">{{ $product->location_province ?? $product->category->name ?? '' }}</span>
                    <span class="shrink-0 ml-2">{{ $product->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
    @endif
</div>

{{-- Tab: Đánh giá --}}
<div id="tab-panel-rating" class="hidden">
    <div class="bg-white rounded-xl border border-gray-100 p-6 mb-5 text-center">
        <div class="text-3xl font-bold text-gray-800">{{ number_format($ratingAvg, 1) }}</div>
        <div class="text-amber-400 text-xl mt-1">
            {{ str_repeat('★', round($ratingAvg)) }}{{ str_repeat('☆', 5 - round($ratingAvg)) }}
        </div>
        <div class="text-sm text-gray-500 mt-2">{{ $ratingCount }} đánh giá</div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 divide-y divide-gray-50">
        @forelse($reviews as $review)
        <div class="p-5">
            <div class="flex items-center gap-3 mb-1.5">
                <span class="w-9 h-9 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm shrink-0">
                    {{ mb_strtoupper(mb_substr($review->user->username ?? 'U', 0, 1)) }}
                </span>
                <div>
                    <div class="text-sm font-semibold text-gray-800">{{ $review->user->username ?? 'Người dùng' }}</div>
                    <div class="text-xs text-amber-500">
                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        <span class="text-gray-400 ml-1">· {{ $review->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            @if($review->comment)
            <p class="text-sm text-gray-600 mt-2">{{ $review->comment }}</p>
            @endif
        </div>
        @empty
        <div class="py-16 text-center text-gray-500">Chưa có đánh giá nào.</div>
        @endforelse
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