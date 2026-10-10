@php
$currentUser = Auth::user();
$role = $currentUser->role ?? null;
$cartCount = 0;

if ($currentUser && class_exists(\App\Models\CartItem::class)) {
try {
$cartCount = \App\Models\CartItem::where('user_id', $currentUser->id)->count();
} catch (\Exception $e) {
$cartCount = 0;
}
}

$navbarCategories = collect([]);
try {
$navbarCategories = \App\Models\Category::where('status', 'active')
->whereNull('parent_id')
->orderBy('name')
->get();
} catch (\Exception $e) {
$navbarCategories = collect([]);
}

$activeVip = null;
if ($currentUser) {
try {
$activeVip = $currentUser->vipSubscriptions()
->where('status', 'active')
->where('end_date', '>', now())
->first();
} catch (\Exception $e) {
$activeVip = null;
}
}

$isHomePage = request()->routeIs('home');
@endphp

{{-- ==================== NAVBAR ==================== --}}
<nav id="main-navbar"
    class="fixed top-0 left-0 right-0 z-[100] transition-all duration-300
            {{ $isHomePage ? 'bg-transparent' : 'bg-white shadow-sm border-b border-gray-100' }}"
    data-home-page="{{ $isHomePage ? 'true' : 'false' }}">

    <div class="w-full">
        <div id="navbar-container"
            class="transition-all duration-300 {{ $isHomePage ? '' : 'bg-white' }}">

            <div class="flex items-center justify-between h-16 gap-4 px-6 lg:px-10">

                {{-- LEFT: Logo + Category --}}
                <div class="flex items-center gap-6 shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <span class="text-2xl">🛒</span>
                        <span id="logo-text" class="text-xl font-extrabold tracking-tight transition-colors
                            {{ $isHomePage ? 'text-white' : 'text-orange-600' }}">
                            Aptech<span id="logo-text-2" class="{{ $isHomePage ? 'text-white' : 'text-gray-800' }}">Shop</span>
                        </span>
                    </a>

                    {{-- Category Dropdown --}}
                    <div class="relative group hidden lg:block">
                        <button id="nav-category-btn"
                            class="flex items-center gap-1.5 text-sm font-medium transition-colors py-2
                                       {{ $isHomePage ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-orange-600' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            Danh mục
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 top-full w-64 bg-white rounded-lg shadow-xl border border-gray-100 py-2 hidden group-hover:block z-50">
                            @foreach($navbarCategories as $cat)
                            <a href="{{ route('home', ['category_id' => $cat->id]) }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                {{ $cat->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- CENTER: Search Bar --}}
                @unless($isHomePage)
                <div class="flex-1 max-w-2xl hidden md:block relative" id="navbar-search-wrapper">
                    <form method="GET" action="{{ route('home') }}"
                        class="flex items-center border border-gray-200 rounded-full overflow-hidden focus-within:border-orange-500 transition-colors bg-white"
                        id="navbar-search-form">

                        <div class="pl-4 pr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                            </svg>
                        </div>

                        <input type="text"
                            name="keyword"
                            id="navbar-search-input"
                            value="{{ request('keyword') }}"
                            placeholder="Tìm kiếm sản phẩm..."
                            autocomplete="off"
                            class="flex-1 border-0 ring-0 outline-none text-sm py-2.5 px-2 bg-transparent">

                        <button type="button"
                            id="navbar-search-clear"
                            class="hidden px-2 text-gray-400 hover:text-gray-600 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <div id="navbar-search-loading" class="hidden px-2">
                            <svg class="w-4 h-4 text-orange-500 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>

                        <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </form>

                    <div id="navbar-search-suggestions"
                        class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-2xl border border-gray-100 z-50 overflow-hidden">
                        <div id="navbar-search-suggestions-content"></div>
                    </div>
                </div>
                @endunless

                {{-- RIGHT: Actions --}}
                <div class="flex items-center gap-2 shrink-0 {{ $isHomePage ? 'ml-auto' : '' }}">
                    @if(!$currentUser)
                    <a href="{{ route('login') }}"
                        class="nav-link text-sm font-medium px-3 py-2 transition-colors
                                  {{ $isHomePage ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-orange-600' }}">
                        Đăng nhập
                    </a>
                    <a href="{{ route('register') }}"
                        class="text-sm font-semibold px-4 py-2 rounded-full transition-colors
                                  {{ $isHomePage ? 'bg-white text-orange-600 hover:bg-gray-100' : 'bg-orange-500 text-white hover:bg-orange-600' }}">
                        Đăng ký
                    </a>
                    @else
                    @if($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link text-sm font-medium px-3 py-2 transition-colors hidden lg:block
                  {{ $isHomePage ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-orange-600' }}">
                        Quản trị
                    </a>
                    @endif

                    @if(in_array($role, ['moderator', 'admin']))
                    <a href="{{ route('moderator.dashboard') }}"
                        class="nav-link text-sm font-medium px-3 py-2 transition-colors hidden lg:block
                  {{ $isHomePage ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-orange-600' }}">
                        Kiểm duyệt
                    </a>
                    @endif

                    @if($currentUser->sellerProfile && $currentUser->sellerProfile->seller_status === 'active')
                    <a href="{{ route('seller.dashboard') }}"
                        class="nav-link text-sm font-medium px-3 py-2 transition-colors hidden lg:block
                                      {{ $isHomePage ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-orange-600' }}">
                        Kênh người bán
                    </a>
                    <a href="{{ route('seller.products.create') }}"
                        class="text-sm font-semibold px-4 py-2 rounded-full transition-colors
                                      {{ $isHomePage ? 'bg-white text-orange-600 hover:bg-gray-100' : 'bg-orange-500 text-white hover:bg-orange-600' }}">
                        Đăng tin
                    </a>
                    @endif

                    <a href="{{ route('cart.index') }}"
                        class="nav-link relative px-3 py-2 transition-colors
                                  {{ $isHomePage ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-orange-600' }}"
                        aria-label="Giỏ hàng">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        @if($cartCount > 0)
                        <span class="absolute top-0 right-1 bg-orange-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                        @endif
                    </a>

                    <div class="relative group">
                        <button class="nav-link flex items-center gap-2 text-sm px-2 py-2 transition-colors
                                           {{ $isHomePage ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-orange-600' }}">
                            <x-user-avatar :user="$currentUser" size="sm" :class="$isHomePage ? 'bg-white/20 text-white' : ''" />
                            @if($activeVip)
                            <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full">VIP</span>
                            @endif
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 hidden lg:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div class="absolute right-0 top-full pt-2 w-52 hidden group-hover:block z-50">
                            <div class="bg-white rounded-lg shadow-xl border border-gray-100 py-2">
                                <div class="px-4 py-2 border-b border-gray-50">
                                    <div class="text-sm font-medium text-gray-800 truncate">{{ $currentUser->display_name }}</div>
                                    <div class="text-xs text-gray-400 truncate">{{ $currentUser->email }}</div>
                                </div>
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Hồ sơ của tôi</a>
                                <a href="{{ route('wallet.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Ví của tôi</a>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Đơn mua</a>
                                <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Yêu thích</a>
                                <a href="{{ route('notifications.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Thông báo</a>
                                <a href="{{ route('messages.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Tin nhắn</a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <a href="{{ route('addresses.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Địa chỉ</a>
                                <a href="{{ route('notification-settings.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Cài đặt</a>
                                @if(!$currentUser->sellerProfile)
                                <form action="{{ route('profile.become-seller') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        Trở thành người bán
                                    </button>
                                </form>
                                @endif
                                <div class="border-t border-gray-100 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">
                                        Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- BOTTOM NAV --}}
            <div id="bottom-nav"
                class="border-t transition-all duration-300 {{ $isHomePage ? 'border-transparent' : 'border-gray-100' }} hidden lg:block">
                <div class="px-2">
                    <div class="flex items-center gap-8 h-11">
                        <a href="{{ route('home') }}"
                            class="nav-link text-sm font-medium py-3 transition-colors
                                  {{ request()->routeIs('home') 
                                      ? ($isHomePage ? 'text-white border-b-2 border-white' : 'text-orange-600 border-b-2 border-orange-500') 
                                      : ($isHomePage ? 'text-white/80 hover:text-white' : 'text-gray-700 hover:text-orange-600') }}">
                            Trang chủ
                        </a>
                        <a href="{{ route('products.index') }}"
                            class="nav-link text-sm font-medium py-3 transition-colors
                                  {{ request()->routeIs('products.*') 
                                      ? ($isHomePage ? 'text-white border-b-2 border-white' : 'text-orange-600 border-b-2 border-orange-500') 
                                      : ($isHomePage ? 'text-white/80 hover:text-white' : 'text-gray-700 hover:text-orange-600') }}">
                            Sản phẩm
                        </a>
                        <a href="{{ route('categories.index') }}"
                            class="nav-link text-sm font-medium py-3 transition-colors
                                  {{ request()->routeIs('categories.*') 
                                      ? ($isHomePage ? 'text-white border-b-2 border-white' : 'text-orange-600 border-b-2 border-orange-500') 
                                      : ($isHomePage ? 'text-white/80 hover:text-white' : 'text-gray-700 hover:text-orange-600') }}">
                            Danh mục
                        </a>
                        <a href="{{ route('stores.index') }}"
                            class="nav-link text-sm font-medium py-3 transition-colors
                                  {{ request()->routeIs('stores.*') 
                                      ? ($isHomePage ? 'text-white border-b-2 border-white' : 'text-orange-600 border-b-2 border-orange-500') 
                                      : ($isHomePage ? 'text-white/80 hover:text-white' : 'text-gray-700 hover:text-orange-600') }}">
                            Cửa hàng
                        </a>
                        <a href="{{ route('vip.index') }}"
                            class="nav-link text-sm font-medium py-3 transition-colors
                                  {{ request()->routeIs('vip.*') 
                                      ? ($isHomePage ? 'text-white border-b-2 border-white' : 'text-orange-600 border-b-2 border-orange-500') 
                                      : ($isHomePage ? 'text-white/80 hover:text-white' : 'text-gray-700 hover:text-orange-600') }}">
                            VIP
                        </a>
                        <div class="ml-auto flex items-center gap-6">
                            <a href="{{ route('support') }}"
                                class="nav-link text-sm font-medium py-3 transition-colors
              {{ request()->routeIs('support') 
                  ? ($isHomePage ? 'text-white border-b-2 border-white' : 'text-orange-600 border-b-2 border-orange-500') 
                  : ($isHomePage ? 'text-white/70 hover:text-white' : 'text-gray-500 hover:text-orange-600') }}">
                                Hỗ trợ
                            </a>
                            <a href="{{ route('contact') }}"
                                class="nav-link text-sm font-medium py-3 transition-colors
              {{ request()->routeIs('contact') 
                  ? ($isHomePage ? 'text-white border-b-2 border-white' : 'text-orange-600 border-b-2 border-orange-500') 
                  : ($isHomePage ? 'text-white/70 hover:text-white' : 'text-gray-500 hover:text-orange-600') }}">
                                Liên hệ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- Spacer --}}
@unless($isHomePage)
<div class="h-28"></div>
@endunless

{{-- JavaScript: Xử lý scroll --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.getElementById('main-navbar');
        const navbarContainer = document.getElementById('navbar-container');
        const bottomNav = document.getElementById('bottom-nav');
        const logoText = document.getElementById('logo-text');
        const logoText2 = document.getElementById('logo-text-2');
        const navCategoryBtn = document.getElementById('nav-category-btn');
        const navLinks = document.querySelectorAll('.nav-link');

        // Kiểm tra có phải trang chủ không
        const isHomePage = navbar.dataset.homePage === 'true';

        function applyLightTheme() {
            // Nền trắng, chữ đen
            navbar.classList.remove('bg-transparent');
            navbar.classList.add('bg-white', 'shadow-sm', 'border-b', 'border-gray-100');
            navbar.style.backgroundColor = '#ffffff';

            if (navbarContainer) {
                navbarContainer.classList.remove('bg-transparent');
                navbarContainer.classList.add('bg-white');
                navbarContainer.style.backgroundColor = '#ffffff';
            }

            if (logoText) {
                logoText.classList.remove('text-white');
                logoText.classList.add('text-orange-600');
            }

            if (logoText2) {
                logoText2.classList.remove('text-white');
                logoText2.classList.add('text-gray-800');
            }

            navLinks.forEach(link => {
                link.classList.remove('text-white/90', 'text-white/80', 'text-white/70', 'text-white', 'hover:text-white');
                link.classList.add('text-gray-700', 'hover:text-orange-600');
            });

            if (navCategoryBtn) {
                navCategoryBtn.classList.remove('text-white/90', 'hover:text-white');
                navCategoryBtn.classList.add('text-gray-700', 'hover:text-orange-600');
            }

            if (bottomNav) {
                bottomNav.classList.remove('border-transparent');
                bottomNav.classList.add('border-gray-100');
            }
        }

        function applyDarkTheme() {
            // Trong suốt, chữ trắng
            navbar.classList.add('bg-transparent');
            navbar.classList.remove('bg-white', 'shadow-sm', 'border-b', 'border-gray-100');
            navbar.style.backgroundColor = 'transparent';

            if (navbarContainer) {
                navbarContainer.classList.add('bg-transparent');
                navbarContainer.classList.remove('bg-white');
                navbarContainer.style.backgroundColor = 'transparent';
            }

            if (logoText) {
                logoText.classList.remove('text-orange-600');
                logoText.classList.add('text-white');
            }

            if (logoText2) {
                logoText2.classList.remove('text-gray-800');
                logoText2.classList.add('text-white');
            }

            navLinks.forEach(link => {
                link.classList.remove('text-gray-700', 'hover:text-orange-600');
                link.classList.add('text-white/90', 'hover:text-white');
            });

            if (navCategoryBtn) {
                navCategoryBtn.classList.remove('text-gray-700', 'hover:text-orange-600');
                navCategoryBtn.classList.add('text-white/90', 'hover:text-white');
            }

            if (bottomNav) {
                bottomNav.classList.add('border-transparent');
                bottomNav.classList.remove('border-gray-100');
            }
        }

        // ✅ NẾU LÀ TRANG CHỦ → xử lý scroll
        if (isHomePage) {
            function handleScroll() {
                const scrolled = window.scrollY > 50;

                if (scrolled) {
                    applyLightTheme();
                } else {
                    applyDarkTheme();
                }
            }

            // Gọi lần đầu
            handleScroll();

            // Lắng nghe scroll
            window.addEventListener('scroll', handleScroll, {
                passive: true
            });

            // Fallback: kiểm tra mỗi 100ms nếu scroll event không hoạt động
            let lastScrollY = window.scrollY;
            setInterval(function() {
                if (Math.abs(window.scrollY - lastScrollY) > 5) {
                    lastScrollY = window.scrollY;
                    handleScroll();
                }
            }, 100);
        } else {
            // ✅ TRANG KHÁC → luôn nền trắng
            applyLightTheme();
        }
    });
</script>