@extends('layouts.app')

@section('title', 'Trang chủ - Aptech Shop')


{{-- ========================================================= --}}
{{-- HERO + THANH TÌM KIẾM --}}
{{-- ========================================================= --}}

@section('hero')

<div class="relative z-50 overflow-visible bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500">

    {{-- Hiệu ứng nền --}}
    <div class="pointer-events-none absolute -left-10 top-6 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>

    <div class="pointer-events-none absolute right-10 -bottom-10 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>


    {{-- Icon trang trí bên trái --}}
    <div class="pointer-events-none hidden lg:flex absolute left-6 top-1/2 -translate-y-1/2 text-6xl opacity-90 gap-6">

        <span class="drop-shadow-lg -rotate-6">📱</span>

        <span class="drop-shadow-lg rotate-6 mt-8">🛋️</span>

    </div>


    {{-- Icon trang trí bên phải --}}
    <div class="pointer-events-none hidden lg:flex absolute right-6 top-1/2 -translate-y-1/2 text-6xl opacity-90 gap-6">

        <span class="drop-shadow-lg rotate-6 mt-8">💻</span>

        <span class="drop-shadow-lg -rotate-6">👜</span>

    </div>


    <div class="relative max-w-7xl mx-auto px-4 pt-14 pb-16 sm:pt-16 sm:pb-20">

        <h1 class="text-center text-3xl sm:text-4xl font-extrabold text-white mb-2 drop-shadow-sm">

            Giá tốt, gần bạn, chốt nhanh!

        </h1>


        <p class="text-center text-white/90 text-sm sm:text-base mb-8">

            Mua bán đồ cũ nhanh chóng, an toàn — hàng ngàn tin đăng mỗi ngày

        </p>


        {{-- ================================================= --}}
        {{-- THANH TÌM KIẾM --}}
        {{-- ================================================= --}}

        <form method="GET"
            action="{{ route('home') }}"
            class="relative z-50 max-w-4xl mx-auto bg-white rounded-full shadow-2xl flex items-center p-2">


            {{-- Ô NHẬP TỪ KHÓA --}}
            <div class="relative flex items-center flex-1 min-w-0 pl-3">


                {{-- Icon search --}}
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6 text-gray-500 shrink-0"
                    viewBox="0 0 20 20"
                    fill="currentColor">

                    <path fill-rule="evenodd"
                        d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                        clip-rule="evenodd" />

                </svg>


                <input
                    id="searchInput"
                    type="text"
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="Tìm sản phẩm..."
                    autocomplete="off"
                    class="w-full !border-0 !ring-0 !outline-none bg-transparent text-base py-3 px-2.5 truncate">


                {{-- ================================================= --}}
                {{-- DROPDOWN GỢI Ý --}}
                {{-- ================================================= --}}

                <div
                    id="searchSuggestions"
                    class="hidden absolute z-[99999] bg-white rounded-xl shadow-2xl border border-gray-200"
                    style="
                        left: 0;
                        right: 0;
                        top: calc(100% + 10px);
                    ">
                </div>

            </div>


            {{-- ĐƯỜNG KẺ --}}
            <div class="hidden sm:block w-px h-7 bg-gray-200 shrink-0"></div>


            {{-- ================================================= --}}
            {{-- KHU VỰC --}}
            {{-- ================================================= --}}

            <div class="hidden sm:flex items-center gap-1.5 pl-3 pr-2 shrink-0 max-w-[190px]">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4 text-orange-500 shrink-0"
                    viewBox="0 0 20 20"
                    fill="currentColor">

                    <path fill-rule="evenodd"
                        d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003a5.741 5.741 0 00.281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 103 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 002.273 1.765 11.842 11.842 0 00.976.544l.062.029.018.008.006.003zM10 11.25a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z"
                        clip-rule="evenodd" />

                </svg>


                <select
                    name="city"
                    class="w-full !border-0 !ring-0 !outline-none bg-transparent text-sm font-medium text-gray-700 truncate cursor-pointer">

                    <option value="">Chọn khu vực</option>

                    @foreach($provinces as $p)

                    <option value="{{ $p }}" @selected(request('city')==$p)>

                        {{ $p }}

                    </option>

                    @endforeach

                </select>

            </div>


            {{-- Giữ category khi tìm kiếm --}}
            @if(request('category_id'))

            <input
                type="hidden"
                name="category_id"
                value="{{ request('category_id') }}">

            @endif


            {{-- ================================================= --}}
            {{-- NÚT TÌM KIẾM --}}
            {{-- ================================================= --}}

            <button
                type="submit"
                class="shrink-0 bg-orange-500 hover:bg-orange-600 text-white font-bold text-base px-7 sm:px-9 py-3 rounded-full transition-colors ml-1">

                Tìm kiếm

            </button>

        </form>

    </div>

</div>

@endsection



{{-- ========================================================= --}}
{{-- CONTENT --}}
{{-- ========================================================= --}}

@section('content')

<div class="relative z-0">


    {{-- ================================================= --}}
    {{-- DANH MỤC --}}
    {{-- ================================================= --}}

    <div class="flex gap-2 overflow-x-auto pb-4 pt-5 mb-4 -mx-1 px-1">


        {{-- TẤT CẢ --}}
        <a href="{{ route('home', ['city' => request('city')]) }}"
            class="shrink-0 flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-medium border
           {{ !request('category_id')
                ? 'bg-orange-500 text-white border-orange-500'
                : 'bg-white text-gray-700 border-gray-200 hover:border-orange-400' }}">


            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round">

                <rect x="3" y="3" width="7" height="7" rx="1"></rect>

                <rect x="14" y="3" width="7" height="7" rx="1"></rect>

                <rect x="3" y="14" width="7" height="7" rx="1"></rect>

                <rect x="14" y="14" width="7" height="7" rx="1"></rect>

            </svg>


            Tất cả

        </a>


        {{-- CÁC DANH MỤC --}}
        @foreach($categories as $cat)

        <a href="{{ route('home', [
                'category_id' => $cat->id,
                'keyword' => request('keyword'),
                'city' => request('city')
            ]) }}"
            class="shrink-0 flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-medium border
               {{ request('category_id') == $cat->id
                    ? 'bg-orange-500 text-white border-orange-500'
                    : 'bg-white text-gray-700 border-gray-200 hover:border-orange-400' }}">

            <x-icon
                :name="$cat->icon_key"
                class="w-4 h-4" />

            {{ $cat->name }}

        </a>

        @endforeach

    </div>



    {{-- ========================================================= --}}
    {{-- 1. TIN ĐĂNG ƯU TIÊN --}}
    {{-- ========================================================= --}}

    @if($priorityProducts->count() > 0)

    <section class="mb-8">

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">
                Tin đăng ưu tiên
            </h2>

            <a href="{{ route('products.priority') }}"
                class="text-orange-500 hover:text-orange-600 font-medium">
                Xem tất cả →
            </a>
            
        </div>

     

</div>


{{-- Kéo ngang --}}
<div class="flex gap-4 overflow-x-auto pb-3">


    @foreach($priorityProducts as $product)

    <a href="{{ route('products.show', $product->id) }}"
        class="group bg-white rounded-xl border border-gray-100
                              overflow-hidden hover:shadow-lg
                              hover:-translate-y-0.5 transition-all
                              flex-shrink-0 w-[220px]">


        {{-- Ảnh --}}
        <div class="relative aspect-square bg-gray-100">

            <x-product-thumb
                :product="$product"
                iconClass="w-12 h-12" />


            {{-- Nhãn ưu tiên --}}
            <span class="absolute top-2 left-2
                                         bg-orange-500 text-white
                                         text-[11px] font-bold
                                         px-2 py-0.5 rounded">

                TIN ƯU TIÊN

            </span>


            {{-- Cho thuê --}}
            @if($product->listing_type === 'rent')

            <span class="absolute top-2 right-2
                                             bg-blue-600 text-white
                                             text-[11px] font-bold
                                             px-2 py-0.5 rounded">

                CHO THUÊ

            </span>

            @endif

        </div>


        {{-- Nội dung --}}
        <div class="p-3">

            <div class="text-sm text-gray-800
                                        font-medium line-clamp-2
                                        min-h-[2.5rem]
                                        group-hover:text-orange-600">

                {{ $product->title }}

            </div>


            {{-- Giá --}}
            <div class="mt-1.5 text-red-600 font-bold">

                @if($product->listing_type === 'rent')

                {{ number_format($product->rent_price_per_day) }}đ

                <span class="text-xs font-normal text-gray-500">
                    /ngày
                </span>

                @else

                {{ number_format($product->price) }}đ

                @endif

            </div>


            {{-- Thành phố --}}
            <div class="mt-1.5 text-xs text-gray-400 truncate">

                {{ $product->city ?? ($product->category->name ?? '') }}

            </div>

        </div>

    </a>

    @endforeach

</div>

</section>

@endif



{{-- ========================================================= --}}
{{-- 2. TIN ĐĂNG MỚI NHẤT --}}
{{-- ========================================================= --}}

@if($latestProducts->count() > 0)

<section class="mb-8">

       <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">
                Tin đăng mới nhất
            </h2>

            <a href="{{ route('products.latest') }}"
                class="text-orange-500 hover:text-orange-600 font-medium">
                Xem tất cả →
            </a>
        </div>


    {{-- Kéo ngang --}}
    <div class="flex gap-4 overflow-x-auto pb-3">


        @foreach($latestProducts as $product)

        <a href="{{ route('products.show', $product->id) }}"
            class="group bg-white rounded-xl border border-gray-100
                              overflow-hidden hover:shadow-lg
                              hover:-translate-y-0.5 transition-all
                              flex-shrink-0 w-[220px]">


            <div class="relative aspect-square bg-gray-100">

                <x-product-thumb
                    :product="$product"
                    iconClass="w-12 h-12" />


                {{-- Nếu sản phẩm đang boost --}}
                @if($product->isCurrentlyBoosted())

                <span class="absolute top-2 left-2
                                             bg-orange-500 text-white
                                             text-[11px] font-bold
                                             px-2 py-0.5 rounded">

                    TIN ƯU TIÊN

                </span>

                @endif


                {{-- Cho thuê --}}
                @if($product->listing_type === 'rent')

                <span class="absolute top-2 right-2
                                             bg-blue-600 text-white
                                             text-[11px] font-bold
                                             px-2 py-0.5 rounded">

                    CHO THUÊ

                </span>

                @endif

            </div>


            <div class="p-3">

                <div class="text-sm text-gray-800
                                        font-medium line-clamp-2
                                        min-h-[2.5rem]
                                        group-hover:text-orange-600">

                    {{ $product->title }}

                </div>


                <div class="mt-1.5 text-red-600 font-bold">

                    @if($product->listing_type === 'rent')

                    {{ number_format($product->rent_price_per_day) }}đ

                    <span class="text-xs font-normal text-gray-500">
                        /ngày
                    </span>

                    @else

                    {{ number_format($product->price) }}đ

                    @endif

                </div>


                <div class="mt-1.5 flex items-center justify-between
                                        text-xs text-gray-400">

                    <span class="truncate">

                        {{ $product->city ?? ($product->category->name ?? '') }}

                    </span>

                    <span class="shrink-0 ml-2">

                        {{ $product->created_at->diffForHumans() }}

                    </span>

                </div>

            </div>

        </a>

        @endforeach

    </div>

</section>

@endif



{{-- ========================================================= --}}
{{-- 3. TẤT CẢ SẢN PHẨM --}}
{{-- ========================================================= --}}

<section>


    <h2 class="text-lg font-bold text-gray-800 mb-4">


        @if(request('keyword'))

        Kết quả cho "{{ request('keyword') }}"

        @else

        🛍️ Tất cả sản phẩm

        @endif


        @if(request('city'))

        <span class="text-orange-600">

            tại {{ request('city') }}

        </span>

        @endif


        <span class="text-gray-400 font-normal text-sm">

            ({{ $products->total() }} sản phẩm)

        </span>

    </h2>



    {{-- Không có sản phẩm --}}
    @if($products->isEmpty())

    <div class="bg-white rounded-xl border border-gray-100
                        py-16 text-center text-gray-500">

        Không tìm thấy sản phẩm nào phù hợp.

    </div>


    @else


    {{-- Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3
                        lg:grid-cols-4 xl:grid-cols-5 gap-4">


        @foreach($products as $product)

        <a href="{{ route('products.show', $product->id) }}"
            class="group bg-white rounded-xl
                              border border-gray-100
                              overflow-hidden
                              hover:shadow-lg
                              hover:-translate-y-0.5
                              transition-all">


            <div class="relative aspect-square bg-gray-100">


                <x-product-thumb
                    :product="$product"
                    iconClass="w-12 h-12" />


                {{-- Tin ưu tiên --}}
                @if($product->isCurrentlyBoosted())

                <span class="absolute top-2 left-2
                                             bg-orange-500 text-white
                                             text-[11px] font-bold
                                             px-2 py-0.5 rounded">

                    TIN ƯU TIÊN

                </span>

                @endif


                {{-- Cho thuê --}}
                @if($product->listing_type === 'rent')

                <span class="absolute top-2 right-2
                                             bg-blue-600 text-white
                                             text-[11px] font-bold
                                             px-2 py-0.5 rounded">

                    CHO THUÊ

                </span>

                @endif

            </div>



            <div class="p-3">


                <div class="text-sm text-gray-800
                                        font-medium line-clamp-2
                                        min-h-[2.5rem]
                                        group-hover:text-orange-600">

                    {{ $product->title }}

                </div>


                {{-- Giá --}}
                <div class="mt-1.5 text-red-600 font-bold">

                    @if($product->listing_type === 'rent')

                    {{ number_format($product->rent_price_per_day) }}đ

                    <span class="text-xs font-normal text-gray-500">
                        /ngày
                    </span>

                    @else

                    {{ number_format($product->price) }}đ

                    @endif

                </div>


                {{-- Thành phố + thời gian --}}
                <div class="mt-1.5 flex items-center
                                        justify-between text-xs text-gray-400">

                    <span class="truncate">

                        {{ $product->city ?? ($product->category->name ?? '') }}

                    </span>

                    <span class="shrink-0 ml-2">

                        {{ $product->created_at->diffForHumans() }}

                    </span>

                </div>

            </div>

        </a>

        @endforeach

    </div>



    {{-- ================================================= --}}
    {{-- PHÂN TRANG --}}
    {{-- ================================================= --}}

    <div class="mt-6">

        {{ $products->links() }}

    </div>


    @endif

</section>

</div>

@endsection



{{-- ========================================================= --}}
{{-- JAVASCRIPT TÌM KIẾM GỢI Ý --}}
{{-- ========================================================= --}}

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {


        const input = document.getElementById('searchInput');

        const suggestions = document.getElementById('searchSuggestions');


        if (!input || !suggestions) {

            return;

        }


        let timer = null;



        {
            {
                --Khi nhập--
            }
        }
        input.addEventListener('input', function() {


            const keyword = this.value.trim();


            clearTimeout(timer);


            {
                {
                    --Ít hơn 2 ký tự--
                }
            }
            if (keyword.length < 2) {

                suggestions.innerHTML = '';

                suggestions.classList.add('hidden');

                return;

            }



            timer = setTimeout(function() {


                fetch(`{{ route('search.suggestions') }}?keyword=${encodeURIComponent(keyword)}`)


                    .then(response => {


                        if (!response.ok) {

                            throw new Error('API lỗi: ' + response.status);

                        }


                        return response.json();

                    })


                    .then(data => {


                        suggestions.innerHTML = '';



                        {
                            {
                                --Không có kết quả--
                            }
                        }
                        if (!data || data.length === 0) {


                            suggestions.innerHTML = `

                            <div class="px-5 py-4 text-gray-500 text-sm">

                                Không tìm thấy sản phẩm liên quan.

                            </div>

                        `;


                            suggestions.classList.remove('hidden');


                            return;

                        }



                        {
                            {
                                --Có kết quả--
                            }
                        }
                        data.forEach(function(item) {


                            const link = document.createElement('a');


                            link.href = item.url;


                            link.className =
                                'flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition border-b border-gray-100 last:border-b-0';



                            link.innerHTML = `

                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center shrink-0 text-xl">

                                🔍

                            </div>


                            <div class="min-w-0 flex-1">

                                <div class="font-semibold text-gray-800 truncate">

                                    ${escapeHtml(item.title)}

                                </div>


                                <div class="text-sm text-gray-400">

                                    ${escapeHtml(item.category)}

                                </div>

                            </div>


                            <div class="text-gray-300 text-xl">

                                ›

                            </div>

                        `;


                            suggestions.appendChild(link);

                        });



                        suggestions.classList.remove('hidden');

                    })


                    .catch(function(error) {


                        console.error('Search suggestion error:', error);


                        suggestions.innerHTML = '';

                        suggestions.classList.add('hidden');

                    });


            }, 250);

        });



        {
            {
                --Click ra ngoài thì đóng--
            }
        }
        document.addEventListener('click', function(event) {


            if (

                !input.contains(event.target) &&

                !suggestions.contains(event.target)

            ) {

                suggestions.classList.add('hidden');

            }

        });



        {
            {
                --Nhấn ESC--
            }
        }
        input.addEventListener('keydown', function(event) {


            if (event.key === 'Escape') {

                suggestions.classList.add('hidden');

            }

        });



        {
            {
                --Chống HTML injection--
            }
        }

        function escapeHtml(text) {


            const div = document.createElement('div');


            div.textContent = text ?? '';


            return div.innerHTML;

        }

    });
</script>

@endpush