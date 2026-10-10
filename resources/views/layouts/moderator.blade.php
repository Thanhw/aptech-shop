<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Moderator Panel') - AptechShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Alert slide-down animation */
        .alert-slide {
            animation: alertSlideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
            transform-origin: top center;
        }

        @keyframes alertSlideDown {
            0% {
                opacity: 0;
                transform: translateY(-16px) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Khi ẩn (JS thêm class này) */
        .alert-slide.alert-hiding {
            animation: alertSlideUp 0.3s cubic-bezier(0.4, 0, 1, 1) both;
        }

        @keyframes alertSlideUp {
            0% {
                opacity: 1;
                transform: translateY(0) scale(1);
                max-height: 200px;
                margin-bottom: 0;
            }

            100% {
                opacity: 0;
                transform: translateY(-16px) scale(0.98);
                max-height: 0;
                margin-bottom: -16px;
            }
        }
    </style>
</head>


<body class="bg-gray-50 min-h-screen">

    <div class="flex min-h-screen">

        {{-- ==================== SIDEBAR ==================== --}}
        @php
        $menus = [
        ['route' => 'moderator.dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard'],
        ['route' => 'moderator.products.index', 'label' => 'Duyệt sản phẩm','icon' => 'box'],
        ['route' => 'moderator.reports.index', 'label' => 'Báo cáo', 'icon' => 'flag'],
        ['route' => 'moderator.reviews.index', 'label' => 'Đánh giá', 'icon' => 'star'],
        ['route' => 'moderator.sellers.index', 'label' => 'Người bán', 'icon' => 'badge'],
        ];

        $badgeCounts = [
        'moderator.products.index' => \App\Models\Product::where('status', 'pending')->count(),
        'moderator.reports.index' => \App\Models\Report::whereIn('status', ['pending', 'reviewing'])->count(),
        'moderator.reviews.index' => \App\Models\Review::where('status', 'hidden')->count(),
        'moderator.sellers.index' => \App\Models\SellerProfile::where('seller_status', 'pending')->count(),
        ];
        @endphp

        <aside class="w-64 bg-white border-r border-gray-200 shrink-0 hidden lg:flex flex-col sticky top-0 h-screen">
            {{-- Brand --}}
            <div class="h-16 px-5 flex items-center border-b border-gray-200 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-gray-800">Kiểm duyệt</div>
                        <div class="text-[10px] text-gray-400">Moderator Panel</div>
                    </div>
                </div>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 overflow-y-auto p-3 space-y-0.5">
                @foreach($menus as $menu)
                @php
                $active = request()->routeIs($menu['route']);
                $badge = $badgeCounts[$menu['route']] ?? 0;
                @endphp
                <a href="{{ route($menu['route']) }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                              {{ $active
                                  ? 'bg-blue-50 text-blue-600 font-semibold'
                                  : 'text-gray-600 hover:bg-gray-50 font-medium' }}">

                    @if($menu['icon'] === 'dashboard')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    @elseif($menu['icon'] === 'box')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    @elseif($menu['icon'] === 'flag')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                    </svg>
                    @elseif($menu['icon'] === 'star')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z" />
                    </svg>
                    @elseif($menu['icon'] === 'badge')
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    @endif

                    <span class="flex-1">{{ $menu['label'] }}</span>

                    @if($badge > 0)
                    <span class="shrink-0 min-w-[20px] h-5 px-1.5 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center">
                        {{ $badge > 99 ? '99+' : $badge }}
                    </span>
                    @endif
                </a>
                @endforeach

                <div class="pt-3 mt-3 border-t border-gray-100">
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Về trang chủ
                    </a>
                </div>
            </nav>

            {{-- Footer --}}
            <div class="p-3 border-t border-gray-200 shrink-0">
                <div class="flex items-center gap-3 px-3 py-2">
                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden">
                        @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover">
                        @else
                        {{ mb_strtoupper(mb_substr(Auth::user()->username ?? 'M', 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-semibold text-gray-800 truncate">{{ Auth::user()->username }}</div>
                        <div class="text-[10px] text-blue-600 truncate font-medium">Kiểm duyệt viên</div>
                    </div>
                </div>
            </div>
        </aside>

        {{-- ==================== MAIN ==================== --}}
        <div class="flex-1 min-w-0">

            {{-- Topbar --}}
            <header class="bg-white border-b border-gray-200 px-6 h-16 flex items-center justify-between sticky top-0 z-30">
                <h2 class="text-base font-bold text-gray-800">@yield('title', 'Dashboard')</h2>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank"
                        class="inline-flex items-center gap-2 text-xs text-gray-600 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Xem trang chủ
                    </a>

                    <div class="w-px h-6 bg-gray-200"></div>

                    <span class="text-xs text-gray-500 hidden sm:block">{{ Auth::user()->username }}</span>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 text-xs text-red-600 hover:text-red-700 px-3 py-2 rounded-lg hover:bg-red-50 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </header>

            {{-- Alerts (nằm ngoài <main> để full-width) --}}
            <div class="px-6 pt-4">
                @include('partials.alerts')
            </div>

            {{-- Content --}}
            <main class="p-6">
                @yield('content')
            </main>
        </div>

    </div>

    {{-- JS cho alerts --}}
    <script>
        function hideAlert(btn) {
            const alert = btn.closest('.alert-slide');
            if (!alert) return;
            alert.classList.add('alert-hiding');
            // Đợi animation xong rồi mới remove khỏi DOM
            setTimeout(() => alert.remove(), 300);
        }

        document.querySelectorAll('.alert-slide').forEach(function(alert) {
            const duration = parseInt(alert.dataset.duration || 4000);
            setTimeout(() => {
                if (document.body.contains(alert)) {
                    alert.classList.add('alert-hiding');
                    setTimeout(() => alert.remove(), 300);
                }
            }, duration);
        });
    </script>

</body>

</html>