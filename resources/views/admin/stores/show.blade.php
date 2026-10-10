@extends('layouts.admin')
@section('title', 'Chi tiết cửa hàng')

@section('content')
@php
    $statusConfig = [
        'active'    => ['label' => 'Hoạt động', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
        'suspended' => ['label' => 'Tạm khóa',  'color' => 'bg-red-50 text-red-700 border-red-200',             'dot' => 'bg-red-500'],
        'inactive'  => ['label' => 'Ẩn',        'color' => 'bg-gray-50 text-gray-600 border-gray-200',          'dot' => 'bg-gray-400'],
    ];
    $status = $statusConfig[$store->status] ?? ['label' => $store->status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'];
@endphp

<div class="space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.stores.index') }}"
               class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-xl font-bold text-gray-800 truncate">{{ $store->name }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Mã cửa hàng: <strong class="text-gray-700">#{{ $store->id }}</strong>
                </p>
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border {{ $status['color'] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
            {{ $status['label'] }}
        </span>
    </div>

    {{-- ==================== SHOP CARD ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

        {{-- Banner --}}
        <div class="h-40 bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400 relative">
            @if($store->banner)
                <img src="{{ asset('storage/' . $store->banner) }}"
                     alt="{{ $store->name }}"
                     class="w-full h-full object-cover">
            @endif
            <div class="pointer-events-none absolute -left-4 top-2 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
            <div class="pointer-events-none absolute right-8 -bottom-4 w-32 h-32 rounded-full bg-white/10 blur-xl"></div>
        </div>

        {{-- Info --}}
        <div class="px-6 py-6">
            <div class="flex flex-col sm:flex-row sm:items-start gap-5">

                {{-- Logo (đè lên banner) --}}
                <div class="w-20 h-20 rounded-2xl bg-white border border-gray-200 shadow-md overflow-hidden shrink-0 flex items-center justify-center relative z-10"
                     style="margin-top: -4.5rem;">
                    @if($store->logo)
                        <img src="{{ asset('storage/' . $store->logo) }}"
                             alt="{{ $store->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-3xl font-bold text-orange-500">
                            {{ mb_strtoupper(mb_substr($store->name ?? 'S', 0, 1)) }}
                        </span>
                    @endif
                </div>

                {{-- Name + Description --}}
                <div class="flex-1 min-w-0">
                    <h2 class="text-xl font-bold text-gray-800">{{ $store->name }}</h2>
                    @if($store->description)
                        <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $store->description }}</p>
                    @else
                        <p class="text-sm text-gray-400 italic mt-1">Chưa có mô tả</p>
                    @endif
                    <p class="text-xs text-gray-400 mt-2 flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Tham gia: {{ $store->created_at->format('d/m/Y') }}
                    </p>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-6">
                <div class="bg-blue-50 rounded-lg p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-blue-700 truncate">{{ $store->user->username ?? '—' }}</div>
                        <div class="text-xs text-blue-600">Chủ sở hữu</div>
                    </div>
                </div>

                <div class="bg-amber-50 rounded-lg p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-amber-700">
                            {{ number_format($store->rating_avg ?? 0, 1) }}
                            <span class="text-xs text-amber-600 font-normal">({{ $store->rating_count ?? 0 }})</span>
                        </div>
                        <div class="text-xs text-amber-600">Đánh giá</div>
                    </div>
                </div>

                <div class="bg-emerald-50 rounded-lg p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-emerald-700">{{ number_format($store->products_count ?? $products->count()) }}</div>
                        <div class="text-xs text-emerald-600">Sản phẩm</div>
                    </div>
                </div>

                <div class="bg-purple-50 rounded-lg p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-purple-700">{{ number_format($store->total_sales ?? 0) }}</div>
                        <div class="text-xs text-purple-600">Đã bán</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== PRODUCTS ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800">Sản phẩm của cửa hàng</h2>
            </div>
            <span class="text-xs text-gray-500">
                <strong class="text-gray-700">{{ $products->count() }}</strong> sản phẩm
            </span>
        </div>

        @if($products->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($products as $product)
                    @php
                        $productStatus = [
                            'active'  => ['label' => 'Đang bán',  'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                            'pending' => ['label' => 'Chờ duyệt', 'color' => 'bg-amber-50 text-amber-700 border-amber-200'],
                            'draft'   => ['label' => 'Nháp',      'color' => 'bg-gray-50 text-gray-600 border-gray-200'],
                            'sold'    => ['label' => 'Đã bán',    'color' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
                            'hidden'  => ['label' => 'Đã ẩn',     'color' => 'bg-red-50 text-red-600 border-red-200'],
                        ];
                        $ps = $productStatus[$product->status] ?? ['label' => $product->status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200'];
                    @endphp

                    <div class="flex items-center gap-4 px-5 py-3 hover:bg-gray-50 transition-colors">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                     alt="{{ $product->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <a href="{{ route('admin.products.show', $product) }}"
                               class="text-sm font-medium text-gray-800 hover:text-orange-600 transition-colors line-clamp-1">
                                {{ $product->title }}
                            </a>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs font-semibold px-2 py-0.5 rounded border {{ $ps['color'] }}">
                                    {{ $ps['label'] }}
                                </span>
                                <span class="text-xs text-gray-400">#{{ $product->id }}</span>
                            </div>
                        </div>

                        <div class="text-right shrink-0">
                            <div class="text-sm font-bold text-red-600">
                                {{ number_format(round($product->price), 0, ',', '.') }}đ
                            </div>
                            <div class="text-xs text-gray-400 mt-0.5">
                                SL: {{ $product->quantity }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-16 text-center">
                <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-gray-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <p class="text-gray-600 font-medium">Cửa hàng chưa có sản phẩm</p>
                <p class="text-sm text-gray-400 mt-1">Sản phẩm của cửa hàng sẽ hiển thị ở đây</p>
            </div>
        @endif
    </div>

    {{-- ==================== ACTIONS ==================== --}}
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('stores.show', $store) }}" target="_blank"
           class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Xem shop bên ngoài
        </a>

        @if($store->status === 'active')
            <form action="{{ route('admin.stores.suspend', $store) }}" method="POST"
                  onsubmit="return confirm('Tạm khóa cửa hàng này?');">
                @csrf @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Tạm khóa
                </button>
            </form>
        @elseif($store->status === 'suspended')
            <form action="{{ route('admin.stores.activate', $store) }}" method="POST"
                  onsubmit="return confirm('Mở khóa cửa hàng này?');">
                @csrf @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                    </svg>
                    Mở khóa
                </button>
            </form>
        @endif

        <a href="{{ route('admin.stores.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors ml-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Quay lại
        </a>
    </div>

</div>
@endsection