@php
    $currentUser = auth('api')->user();
    $role = $currentUser->role ?? null;
    $cartCount = $currentUser
        ? \App\Models\CartItem::where('user_id', $currentUser->id)->count()
        : 0;
@endphp

<header class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-4">

        {{-- LOGO --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">

            {{-- Icon giỏ hàng SVG --}}
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-9 h-9 text-gray-900"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <circle cx="9" cy="20" r="1"></circle>
                <circle cx="18" cy="20" r="1"></circle>

                <path d="M3 4h2l2.4 11.5a2 2 0 0 0 2 1.5h7.8a2 2 0 0 0 2-1.5L21 8H6"></path>

                <path d="M16 4l2-2"></path>
                <path d="M18 2l1 2"></path>

            </svg>

            <span class="text-xl font-extrabold text-orange-600 tracking-tight">
                Aptech<span class="text-gray-800">Shop</span>
            </span>

        </a>


        {{-- SEARCH TRÊN CÁC TRANG KHÁC HOME --}}
        @unless(request()->routeIs('home'))

            <form method="GET"
                  action="{{ route('home') }}"
                  class="hidden md:flex flex-1 max-w-2xl items-center border-2 border-orange-500 rounded-full overflow-hidden">

                <select name="category_id"
                        class="text-sm text-gray-600 bg-gray-50 border-none focus:ring-0 pl-4 pr-2 py-2.5 max-w-[140px]">

                    <option value="">Tất cả</option>

                    @foreach(\App\Models\Category::orderBy('name')->get() as $cat)

                        <option value="{{ $cat->id }}"
                            @selected(request('category_id') == $cat->id)>
                            {{ $cat->name }}
                        </option>

                    @endforeach

                </select>

                <input type="text"
                       name="keyword"
                       value="{{ request('keyword') }}"
                       placeholder="Tìm kiếm sản phẩm, đồ cũ..."
                       class="flex-1 border-none focus:ring-0 text-sm py-2.5 px-3">

                <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 shrink-0">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4 h-4"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-4-4"></path>

                    </svg>

                </button>

            </form>

        @endunless


        {{-- MENU BÊN PHẢI --}}
        <div class="ml-auto flex items-center gap-2 shrink-0 text-sm">

            {{-- CHƯA ĐĂNG NHẬP --}}
            @guest('api')

                <a href="{{ route('login') }}"
                   class="border border-gray-200 rounded-full px-4 py-2 text-gray-700 font-medium
                          hover:border-orange-400 hover:text-orange-600 transition">

                    Đăng nhập

                </a>

                <a href="{{ route('register') }}"
                   class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded-full transition">

                    Đăng ký

                </a>

            @else

                {{-- ADMIN --}}
                @if($role === 'admin')

                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-2 border border-gray-200 rounded-full px-4 py-2
                              text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600 transition">

                        {{-- Settings --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"></path>
                            <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.5 1.5-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.03 1.56V20h-2.12v-.4a1.7 1.7 0 0 0-1.03-1.56 1.7 1.7 0 0 0-1.88.34l-.06.06-1.5-1.5.06-.06A1.7 1.7 0 0 0 9.2 15a1.7 1.7 0 0 0-1.56-1.03H7V11.9h.64A1.7 1.7 0 0 0 9.2 10.9a1.7 1.7 0 0 0-.34-1.88l-.06-.06 1.5-1.5.06.06a1.7 1.7 0 0 0 1.88.34A1.7 1.7 0 0 0 13.27 6.3V6h2.12v.3a1.7 1.7 0 0 0 1.03 1.56 1.7 1.7 0 0 0 1.88-.34l.06-.06 1.5 1.5-.06.06a1.7 1.7 0 0 0-.34 1.88 1.7 1.7 0 0 0 1.56 1.03h.4v2.12h-.4A1.7 1.7 0 0 0 19.4 15z"></path>

                        </svg>

                        Trang quản trị

                    </a>


                {{-- SELLER --}}
                @elseif($role === 'seller')

                    <a href="{{ route('seller.dashboard') }}"
                       class="flex items-center gap-2 border border-gray-200 rounded-full px-4 py-2
                              text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600 transition">

                        {{-- Dashboard icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>

                        </svg>

                        Kênh người bán

                    </a>


                    <a href="{{ route('products.my') }}"
                       class="flex items-center gap-2 border border-gray-200 rounded-full px-4 py-2
                              text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600 transition">

                        {{-- Package --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="m21 8-9 5-9-5"></path>
                            <path d="M3 8l9-5 9 5v8l-9 5-9-5z"></path>
                            <path d="M12 13v8"></path>

                        </svg>

                        Tin đã đăng

                    </a>


                    <a href="{{ route('products.create') }}"
                       class="flex items-center gap-2 bg-orange-500 hover:bg-orange-600
                              text-white font-semibold px-4 py-2 rounded-full transition">

                        {{-- Plus --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M12 5v14"></path>
                            <path d="M5 12h14"></path>

                        </svg>

                        Đăng tin

                    </a>


                {{-- BUYER --}}
                @else

                    {{-- YÊU THÍCH --}}
                    <a href="{{ route('wishlist.index') }}"
                       class="flex items-center gap-2 border border-gray-200 rounded-full px-4 py-2
                              text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600 transition">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M20.8 8.6c0 5.5-8.8 10.2-8.8 10.2S3.2 14.1 3.2 8.6A4.6 4.6 0 0 1 12 6.1a4.6 4.6 0 0 1 8.8 2.5z"></path>

                        </svg>

                        Yêu thích

                    </a>


                    {{-- ĐƠN MUA --}}
                    <a href="{{ route('orders.index') }}"
                       class="flex items-center gap-2 border border-gray-200 rounded-full px-4 py-2
                              text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600 transition">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M6 2h12v20H6z"></path>
                            <path d="M9 6h6"></path>
                            <path d="M9 10h6"></path>
                            <path d="M9 14h4"></path>

                        </svg>

                        Đơn mua

                    </a>


                    {{-- GIỎ HÀNG --}}
                    <a href="{{ route('cart.index') }}"
                       class="relative border border-gray-200 rounded-full w-10 h-10
                              flex items-center justify-center text-gray-700
                              hover:border-orange-400 hover:text-orange-600 transition"
                       title="Giỏ hàng">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <circle cx="9" cy="20" r="1"></circle>
                            <circle cx="18" cy="20" r="1"></circle>

                            <path d="M3 4h2l2.4 11.5a2 2 0 0 0 2 1.5h7.8a2 2 0 0 0 2-1.5L21 8H6"></path>

                        </svg>


                        @if($cartCount > 0)

                            <span class="absolute -top-1.5 -right-1.5
                                         bg-orange-500 text-white text-[10px]
                                         font-bold w-4 h-4 rounded-full
                                         flex items-center justify-center">

                                {{ $cartCount }}

                            </span>

                        @endif

                    </a>

                @endif


                {{-- USER MENU --}}
                <div class="relative group">

                    <button class="flex items-center gap-1.5 text-gray-700 font-medium
                                   border border-gray-200 rounded-full pl-1.5 pr-3 py-1.5
                                   hover:border-orange-400 transition">

                        <span class="w-7 h-7 rounded-full bg-orange-100 text-orange-600
                                     flex items-center justify-center font-bold text-sm">

                            {{ mb_strtoupper(mb_substr($currentUser->name, 0, 1)) }}

                        </span>


                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-3.5 h-3.5 text-gray-400"
                             viewBox="0 0 20 20"
                             fill="currentColor">

                            <path fill-rule="evenodd"
                                  d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                  clip-rule="evenodd"/>

                        </svg>

                    </button>


                    {{-- DROPDOWN --}}
                    <div class="absolute right-0 top-full pt-2 w-44 hidden group-hover:block">

                        <div class="bg-white rounded-lg shadow-lg border border-gray-100 py-1">

                            <div class="px-4 py-2 text-xs text-gray-500 truncate">

                                {{ $currentUser->name }}

                            </div>


                            <a href="{{ route('profile.show') }}"
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">

                                Hồ sơ của tôi

                            </a>


                            @if(!in_array($role, ['admin', 'seller']))

                                <a href="{{ route('buyer.dashboard') }}"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">

                                    Chi tiêu

                                </a>

                            @endif


                            <form action="{{ route('logout') }}" method="POST">

                                @csrf

                                <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm
                                               text-gray-700 hover:bg-gray-50">

                                    Đăng xuất

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @endguest

        </div>

    </div>


    {{-- SEARCH MOBILE --}}
    @unless(request()->routeIs('home'))

        <form method="GET"
              action="{{ route('home') }}"
              class="md:hidden px-4 pb-3 flex items-center
                     border-2 border-orange-500 rounded-full overflow-hidden">

            <input type="text"
                   name="keyword"
                   value="{{ request('keyword') }}"
                   placeholder="Tìm kiếm..."
                   class="flex-1 border-none focus:ring-0 text-sm py-2 px-3">

            <button type="submit"
                    class="bg-orange-500 text-white px-4 py-2">

                Tìm

            </button>

        </form>

    @endunless

</header>