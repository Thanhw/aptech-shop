@extends('layouts.app')

@section('title', 'Quản lý sản phẩm - Kênh người bán')

@section('hero')
    <div class="relative overflow-hidden bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500">
        <div class="pointer-events-none absolute -left-10 top-6 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none absolute right-10 -bottom-10 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 pt-12 pb-14">
            <div class="flex items-center justify-between">
                <div class="text-white font-black text-2xl tracking-wide">
                    <span class="inline-flex items-center gap-2"> <span class="w-9 h-9 rounded-full bg-white text-orange-500 flex items-center justify-center">🏪</span> Chợ Tốt</span>
                </div>
                <div class="hidden md:flex gap-8 text-white text-sm font-semibold">
                    <a href="{{ route('home') }}" class="hover:text-yellow-100">Trang chủ</a>
                    <a href="{{ route('products.my') }}" class="hover:text-yellow-100">Kênh người bán</a>
                    <a href="{{ route('products.create') }}" class="hover:text-yellow-100">Đăng tin</a>
                </div>
            </div>

            <div class="mt-10 text-center">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white mb-2 drop-shadow-sm">
                    Giá tốt, gần bạn, chốt nhanh!
                </h1>
                <p class="text-white/90 text-sm sm:text-base">
                    Quản lý tin đăng, hàng hóa, đơn hàng và kho hàng của bạn
                </p>
            </div>

            <form method="GET" action="{{ route('products.my') }}" class="max-w-4xl mx-auto bg-white rounded-full shadow-2xl flex items-center p-2 mt-7">
                <div class="flex items-center flex-1 min-w-0 pl-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                    </svg>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm sản phẩm..."
                           class="w-full !border-0 !ring-0 !outline-none bg-transparent text-base py-3 px-2.5 truncate">
                </div>

                <div class="hidden sm:block w-px h-7 bg-gray-200 shrink-0"></div>

                <div class="hidden sm:flex items-center gap-1.5 pl-3 pr-2 shrink-0 max-w-[190px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-500 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.69 18.933l.003.001C9.89 19.02 10 19 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 00.281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 103 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 002.273 1.765 11.842 11.842 0 00.976.544l.062.029.018.008.006.003zM10 11.25a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" clip-rule="evenodd" />
                    </svg>
                    <select name="category_id" class="w-full !border-0 !ring-0 !outline-none bg-transparent text-sm font-medium text-gray-700 truncate cursor-pointer">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="shrink-0 bg-orange-500 hover:bg-orange-600 text-white font-bold text-base px-7 sm:px-9 py-3 rounded-full transition-colors ml-1">
                    Tìm kiếm
                </button>
            </form>
        </div>
    </div>
@endsection

@section('content')

<div class="flex flex-col lg:flex-row gap-6">

    @include('seller.partials.sidebar')

    <div class="flex-1 min-w-0">

        <div class="flex flex-wrap gap-3 mb-5">
            <a href="{{ route('products.my') }}" class="shrink-0 flex items-center gap-2 px-4 py-2 rounded-full border border-orange-200 bg-orange-50 text-orange-600 font-bold text-sm">
                <span>📦</span> Sản phẩm của tôi
            </a>
            <a href="{{ route('products.create') }}" class="shrink-0 flex items-center gap-2 px-4 py-2 rounded-full border border-gray-200 bg-white text-gray-700 font-bold text-sm">
                <span>➕</span> Đăng sản phẩm
            </a>
            <a href="{{ route('seller.dashboard') }}" class="shrink-0 flex items-center gap-2 px-4 py-2 rounded-full border border-gray-200 bg-white text-gray-700 font-bold text-sm">
                <span>📊</span> Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-xl bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-2xl font-black text-gray-900">{{ $stats['total'] ?? 0 }}</span>
                    <span class="text-xl">📦</span>
                </div>
                <div class="text-xs font-semibold text-gray-500 mt-2 uppercase tracking-wide">
                    Tổng tin đăng
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-2xl font-black text-green-600">{{ $stats['active'] ?? 0 }}</span>
                    <span class="text-xl">✅</span>
                </div>
                <div class="text-xs font-semibold text-gray-500 mt-2 uppercase tracking-wide">
                    Đang hiển thị
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-2xl font-black text-amber-600">{{ $stats['pending'] ?? 0 }}</span>
                    <span class="text-xl">⏳</span>
                </div>
                <div class="text-xs font-semibold text-gray-500 mt-2 uppercase tracking-wide">
                    Chờ duyệt
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-2xl font-black text-indigo-600">{{ $stats['sold'] ?? 0 }}</span>
                    <span class="text-xl">💰</span>
                </div>
                <div class="text-xs font-semibold text-gray-500 mt-2 uppercase tracking-wide">
                    Đã bán
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-2xl p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase">Doanh thu</span>
                    <span>💸</span>
                </div>
                <div class="text-2xl font-black mt-4">12.5M</div>
                <div class="text-[11px] mt-2 opacity-90">+8% so với tuần trước</div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase text-gray-500">Đơn mới</span>
                    <span class="text-xl">🛒</span>
                </div>
                <div class="text-2xl font-black mt-4 text-gray-900">08</div>
                <div class="text-[11px] mt-2 text-gray-500">+02 hôm nay</div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase text-gray-500">Khách hàng</span>
                    <span class="text-xl">👥</span>
                </div>
                <div class="text-2xl font-black mt-4 text-gray-900">126</div>
                <div class="text-[11px] mt-2 text-gray-500">Đang quan tâm</div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase text-gray-500">Công việc</span>
                    <span class="text-xl">⚡</span>
                </div>
                <div class="text-2xl font-black mt-4 text-gray-900">03</div>
                <div class="text-[11px] mt-2 text-gray-500">Chờ xử lý</div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
            <a href="{{ route('products.create') }}" class="bg-white border border-orange-100 rounded-2xl p-4 hover:shadow-sm transition">
                <div class="text-2xl mb-2">➕</div>
                <div class="text-sm font-bold text-gray-800">Tạo tin mới</div>
            </a>
            <a href="{{ route('seller.wallet') }}" class="bg-white border border-orange-100 rounded-2xl p-4 hover:shadow-sm transition">
                <div class="text-2xl mb-2">💵</div>
                <div class="text-sm font-bold text-gray-800">Rút tiền</div>
            </a>
            <a href="{{ route('orders.index') }}" class="bg-white border border-orange-100 rounded-2xl p-4 hover:shadow-sm transition">
                <div class="text-2xl mb-2">📦</div>
                <div class="text-sm font-bold text-gray-800">Đơn hàng</div>
            </a>
            <a href="{{ route('seller.customers') }}" class="bg-white border border-orange-100 rounded-2xl p-4 hover:shadow-sm transition">
                <div class="text-2xl mb-2">💬</div>
                <div class="text-sm font-bold text-gray-800">Khách hàng</div>
            </a>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm mb-4">
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex-1 min-w-[280px]">
                    <label class="block text-[11px] font-bold uppercase text-gray-500 mb-2">Tìm kiếm nhanh</label>
                    <form method="GET" action="{{ route('products.my') }}" class="flex gap-2">
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none" placeholder="Tên sản phẩm, mô tả, danh mục...">
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl font-semibold text-sm">
                            Tìm
                        </button>
                    </form>
                </div>

                <div class="min-w-[180px]">
                    <label class="block text-[11px] font-bold uppercase text-gray-500 mb-2">Bộ lọc nhanh</label>
                    <form method="GET" action="{{ route('products.my') }}" class="flex gap-2">
                        <select name="category_id" class="border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                            <option value="">Tất cả danh mục</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-xl font-semibold text-sm">Lọc</button>
                    </form>
                </div>

                <div class="min-w-[150px]">
                    <label class="block text-[11px] font-bold uppercase text-gray-500 mb-2">Sắp xếp</label>
                    <form method="GET" action="{{ route('products.my') }}" class="flex gap-2">
                        <select name="sort" class="border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-orange-200 focus:border-orange-400 outline-none">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá thấp → cao</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá cao → thấp</option>
                            <option value="views" {{ request('sort') == 'views' ? 'selected' : '' }}>Lượt xem</option>
                        </select>
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl font-semibold text-sm">Áp dụng</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-4 gap-4 mb-5">
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase text-gray-500">Bán hàng</span>
                    <span class="text-xl">📈</span>
                </div>
                <div class="mt-3 text-sm text-gray-700">Doanh thu hôm nay</div>
                <div class="text-xl font-black text-orange-600 mt-2">4.2M</div>
                <div class="text-xs text-gray-400 mt-2">+15% so ngày trước</div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase text-gray-500">Đơn hàng</span>
                    <span class="text-xl">🛍️</span>
                </div>
                <div class="mt-3 text-sm text-gray-700">Đơn mới chờ xử lý</div>
                <div class="text-xl font-black text-gray-900 mt-2">08</div>
                <div class="text-xs text-gray-400 mt-2">Giao dịch đang chạy</div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase text-gray-500">Ví tiền</span>
                    <span class="text-xl">💳</span>
                </div>
                <div class="mt-3 text-sm text-gray-700">Số dư khả dụng</div>
                <div class="text-xl font-black text-green-600 mt-2">15.2M</div>
                <div class="text-xs text-gray-400 mt-2">Rút tiền nhanh</div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase text-gray-500">Quảng bá</span>
                    <span class="text-xl">🚀</span>
                </div>
                <div class="mt-3 text-sm text-gray-700">Gói VIP</div>
                <div class="text-xl font-black text-indigo-600 mt-2">Active</div>
                <div class="text-xs text-gray-400 mt-2">Hiệu quả tăng lên</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-5">
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="font-black text-gray-800">Đơn hàng mới</span>
                    <span class="text-xs bg-orange-50 text-orange-600 px-3 py-1 rounded-full font-bold">Live</span>
                </div>
                <div class="mt-4 space-y-3">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-700">#1201 - iPhone 13 Pro Max</span>
                        <span class="text-xs bg-green-50 text-green-700 px-2 py-1 rounded-full">Đã thanh toán</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-700">#1202 - MacBook Air M1</span>
                        <span class="text-xs bg-amber-50 text-amber-700 px-2 py-1 rounded-full">Chờ xác nhận</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-700">#1203 - Ipad mini</span>
                        <span class="text-xs bg-blue-50 text-blue-700 px-2 py-1 rounded-full">Đang giao</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="font-black text-gray-800">Sản phẩm hot</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-3 py-1 rounded-full font-bold">Chốt đơn</span>
                </div>
                <div class="mt-4 space-y-3">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-700">iPhone 13 Pro Max</span>
                        <span class="text-sm font-bold text-red-600">33M</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-700">Samsung S22 Ultra</span>
                        <span class="text-sm font-bold text-red-600">22M</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-700">MacBook Air M1</span>
                        <span class="text-sm font-bold text-red-600">18M</span>
                    </div>
                </div>
            </div>
        </div>

        @php
            $currentTab = request('status', '');
            $tabs = [
                '' => 'Tất cả',
                'active' => 'Đang hiển thị',
                'pending' => 'Chờ duyệt',
                'sold' => 'Đã bán',
                'hidden' => 'Đã ẩn',
            ];
        @endphp

        <div class="flex gap-2 overflow-x-auto pb-1 mb-4">
            @foreach($tabs as $value => $label)
                <a href="{{ route('products.my', ($value ? ['status' => $value] : [])) }}" class="shrink-0 px-4 py-1.5 rounded-full text-sm font-medium border {{ $currentTab === $value ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-700 border-gray-200 hover:border-orange-400' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm">
            @forelse($products as $p)
                <div class="flex items-center gap-4 p-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                    <div class="w-16 h-16 rounded-lg bg-gray-100 shrink-0 flex items-center justify-center overflow-hidden">
                        @if($p->images && $p->images->count() > 0)
                            @php $image = $p->images->first(); @endphp
                            <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $p->title }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <span class="text-2xl hidden">📦</span>
                        @else
                            <span class="text-2xl">📦</span>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-gray-800 line-clamp-1">
                            {{ $p->title }}
                        </div>

                        <div class="flex items-center flex-wrap gap-2 mt-1">
                            @if($p->discount_percent && $p->price !== null)
                                <span class="text-red-600 font-bold text-sm">
                                    {{ number_format($p->price * (100 - $p->discount_percent) / 100) }}đ
                                </span>
                                <span class="text-gray-400 text-xs line-through">
                                    {{ number_format($p->price) }}đ
                                </span>
                                <span class="text-[11px] font-bold text-white bg-red-500 px-1.5 py-0.5 rounded">
                                    -{{ $p->discount_percent }}%
                                </span>
                            @elseif($p->price !== null)
                                <span class="text-red-600 font-bold text-sm">
                                    {{ number_format($p->price) }}đ
                                </span>
                            @else
                                <span class="text-gray-500 text-sm">
                                    Liên hệ
                                </span>
                            @endif
                        </div>

                        <div class="text-xs text-gray-400 mt-1">
                            👁️ {{ $p->views ?? 0 }} lượt xem
                            @if($p->created_at)
                                · {{ $p->created_at->diffForHumans() }}
                            @endif
                        </div>
                    </div>

                    @php
                        $statusLabel = [
                            'active' => 'Đang hiển thị',
                            'pending' => 'Chờ duyệt',
                            'sold' => 'Đã bán',
                            'hidden' => 'Đã ẩn',
                        ];

                        $statusClass = [
                            'active' => 'bg-green-50 text-green-700',
                            'pending' => 'bg-amber-50 text-amber-700',
                            'sold' => 'bg-indigo-50 text-indigo-700',
                            'hidden' => 'bg-gray-100 text-gray-500',
                        ];
                    @endphp

                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0 {{ $statusClass[$p->status] ?? 'bg-gray-100 text-gray-500' }}">
                        {{ $statusLabel[$p->status] ?? $p->status }}
                    </span>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('products.edit', $p->id) }}" class="text-sm font-medium text-gray-600 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-orange-400 hover:text-orange-500 transition">
                            Sửa
                        </a>

                        <form action="{{ route('products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-medium text-red-600 px-3 py-1.5 rounded-lg border border-red-200 hover:bg-red-50 hover:border-red-400 transition">
                                Xóa
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="py-16 text-center">
                    <div class="text-4xl mb-3">📦</div>
                    <div class="text-gray-500">
                        @if($currentTab)
                            Không có sản phẩm nào ở trạng thái "{{ $tabs[$currentTab] ?? $currentTab }}".
                        @else
                            Bạn chưa có sản phẩm nào.
                        @endif
                    </div>
                    <a href="{{ route('products.create') }}" class="inline-block mt-4 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-full text-sm font-semibold">
                        + Đăng sản phẩm
                    </a>
                </div>
            @endforelse
        </div>

    </div>

</div>

@endsection