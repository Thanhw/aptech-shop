@php
    $sellerActive = fn($routeName) => request()->routeIs($routeName) ? 'bg-orange-50 text-orange-600 font-semibold' : 'text-gray-600 hover:bg-gray-50';
@endphp

<aside class="w-full lg:w-60 shrink-0">
    <div class="bg-white rounded-xl border border-gray-100 p-3 sticky top-20">
        <div class="px-3 py-2 mb-1 text-xs font-semibold text-gray-400 uppercase tracking-wide">Kênh người bán</div>
        <nav class="flex flex-col gap-1">
            <a href="{{ route('seller.dashboard') }}" 
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $sellerActive('seller.dashboard') }}">
                <span>📊</span> Tổng quan
            </a>
            <a href="{{ route('seller.products.index') }}" 
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $sellerActive('seller.products.*') }}">
                <span>📦</span> Quản lý sản phẩm
            </a>
            <a href="{{ route('seller.products.create') }}" 
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $sellerActive('seller.products.create') }}">
                <span>➕</span> Đăng sản phẩm
            </a>
            <a href="{{ route('seller.orders.index') }}" 
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $sellerActive('seller.orders.*') }}">
                <span>📋</span> Đơn hàng
            </a>
            <a href="{{ route('seller.wallet') }}" 
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $sellerActive('seller.wallet') }}">
                <span>💰</span> Ví thanh toán
            </a>
            <a href="{{ route('seller.promotions.index') }}" 
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $sellerActive('seller.promotions.*') }}">
                <span>🔥</span> Khuyến mãi
            </a>
            <a href="{{ route('seller.customers') }}" 
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $sellerActive('seller.customers') }}">
                <span>💬</span> Chăm sóc khách hàng
            </a>
            <a href="{{ route('vip.index') }}" 
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm {{ $sellerActive('vip.index') }}">
                <span>⭐</span> Nâng cấp VIP
            </a>
        </nav>
    </div>
</aside>