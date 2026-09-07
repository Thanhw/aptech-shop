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
    
    // Lấy categories cho search form
    $navbarCategories = collect([]);
    try {
        $navbarCategories = \App\Models\Category::where('status', 'active')
            ->orderBy('name')
            ->get();
    } catch (\Exception $e) {
        $navbarCategories = collect([]);
    }
@endphp

<header class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-1.5 shrink-0">
            <span class="text-2xl">🛒</span>
            <span class="text-xl font-extrabold text-orange-600 tracking-tight">Aptech<span class="text-gray-800">Shop</span></span>
        </a>

        @unless(request()->routeIs('home'))
            <form method="GET" action="{{ route('home') }}" class="hidden md:flex flex-1 max-w-2xl items-center border-2 border-orange-500 rounded-full overflow-hidden">
                <select name="category_id" class="text-sm text-gray-600 bg-gray-50 border-none focus:ring-0 pl-4 pr-2 py-2.5 max-w-[140px]">
                    <option value="">Tất cả</option>
                    @foreach($navbarCategories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm kiếm sản phẩm, đồ cũ..."
                       class="flex-1 border-none focus:ring-0 text-sm py-2.5 px-3">
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </form>
        @endunless

        <div class="ml-auto flex items-center gap-2 shrink-0 text-sm">
            @if(!$currentUser)
                <a href="{{ route('login') }}"
                   class="border border-gray-200 rounded-full px-4 py-2 text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600">
                    Đăng nhập
                </a>
                <a href="{{ route('register') }}" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded-full">
                    Đăng ký
                </a>
            @else
                @if($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="border border-gray-200 rounded-full px-4 py-2 text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600">
                        🛠️ Trang quản trị
                    </a>
                @endif

                @php
                    $sellerProfile = null;
                    try {
                        $sellerProfile = $currentUser->sellerProfile;
                    } catch (\Exception $e) {
                        $sellerProfile = null;
                    }
                @endphp

                @if($sellerProfile && $sellerProfile->seller_status === 'active')
                    <a href="{{ route('seller.dashboard') }}"
                       class="border border-gray-200 rounded-full px-4 py-2 text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600">
                        📊 Kênh người bán
                    </a>
                    <a href="{{ route('seller.products.index') }}"
                       class="border border-gray-200 rounded-full px-4 py-2 text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600">
                        📦 Tin đã đăng
                    </a>
                    <a href="{{ route('seller.products.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded-full">
                        + Đăng tin
                    </a>
                @endif

                <a href="{{ route('wishlist.index') }}"
                   class="border border-gray-200 rounded-full px-4 py-2 text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600">
                    ❤️ Yêu thích
                </a>
                
                <a href="{{ route('orders.index') }}"
                   class="border border-gray-200 rounded-full px-4 py-2 text-gray-700 font-medium hover:border-orange-400 hover:text-orange-600">
                    📦 Đơn mua
                </a>
                
                <a href="{{ route('cart.index') }}"
                   class="relative border border-gray-200 rounded-full w-10 h-10 flex items-center justify-center text-gray-700 hover:border-orange-400 hover:text-orange-600"
                   title="Giỏ hàng">
                    🛒
                    @if($cartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 bg-orange-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                <div class="relative group">
                    <button class="flex items-center gap-1.5 text-gray-700 font-medium border border-gray-200 rounded-full pl-1.5 pr-3 py-1.5 hover:border-orange-400">
                        <span class="w-7 h-7 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm">
                            {{ mb_strtoupper(mb_substr($currentUser->username ?? 'U', 0, 1)) }}
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                    <div class="absolute right-0 top-full pt-2 w-44 hidden group-hover:block z-50">
                        <div class="bg-white rounded-lg shadow-lg border border-gray-100 py-1">
                            <div class="px-4 py-2 text-xs text-gray-500 truncate">{{ $currentUser->username ?? $currentUser->email }}</div>
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">👤 Hồ sơ của tôi</a>
                            <a href="{{ route('wallet.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">💰 Ví của tôi</a>
                            <a href="{{ route('notifications.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🔔 Thông báo</a>
                            <a href="{{ route('messages.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">💬 Tin nhắn</a>
                            
                            @if(!$sellerProfile)
                                <form action="{{ route('profile.become-seller') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        🏪 Trở thành người bán
                                    </button>
                                </form>
                            @endif
                            
                            @if($role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">🛠️ Quản trị</a>
                            @endif
                            <hr class="my-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">🚪 Đăng xuất</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @unless(request()->routeIs('home'))
        <form method="GET" action="{{ route('home') }}" class="md:hidden px-4 pb-3 flex items-center border-2 border-orange-500 rounded-full overflow-hidden">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm kiếm..."
                   class="flex-1 border-none focus:ring-0 text-sm py-2 px-3">
            <button type="submit" class="bg-orange-500 text-white px-4 py-2">Tìm</button>
        </form>
    @endunless
</header>