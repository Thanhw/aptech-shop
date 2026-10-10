@extends('layouts.admin')
@section('title', 'Chi tiết người bán')

@section('content')
@php
    $statusConfig = [
        'pending'   => ['label' => 'Chờ duyệt',  'color' => 'bg-amber-50 text-amber-700 border-amber-200',    'dot' => 'bg-amber-500'],
        'active'    => ['label' => 'Hoạt động',  'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
        'suspended' => ['label' => 'Tạm khóa',   'color' => 'bg-red-50 text-red-700 border-red-200',          'dot' => 'bg-red-500'],
        'rejected'  => ['label' => 'Đã từ chối', 'color' => 'bg-gray-50 text-gray-600 border-gray-200',       'dot' => 'bg-gray-400'],
    ];
    $status = $statusConfig[$sellerProfile->seller_status] ?? ['label' => $sellerProfile->seller_status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'];
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.sellers.index') }}"
               class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-xl font-bold text-gray-800 truncate">{{ $sellerProfile->shop_name ?? $sellerProfile->user->username }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">Mã người bán: <strong class="text-gray-700">#{{ $sellerProfile->id }}</strong></p>
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border {{ $status['color'] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
            {{ $status['label'] }}
        </span>
    </div>

    {{-- Success --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Profile Card --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-start gap-5 flex-wrap">
            {{-- Avatar --}}
            <div class="w-20 h-20 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-3xl shrink-0 overflow-hidden">
                @if($sellerProfile->user && $sellerProfile->user->avatar)
                    <img src="{{ asset('storage/' . $sellerProfile->user->avatar) }}" alt="{{ $sellerProfile->user->username }}" class="w-full h-full object-cover">
                @else
                    {{ mb_strtoupper(mb_substr($sellerProfile->user->username ?? 'U', 0, 1)) }}
                @endif
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <h2 class="text-xl font-bold text-gray-800">{{ $sellerProfile->shop_name ?? $sellerProfile->user->username }}</h2>
                @if($sellerProfile->bio)
                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $sellerProfile->bio }}</p>
                @else
                    <p class="text-sm text-gray-400 italic mt-1">Chưa có mô tả</p>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm mt-3">
                    <div>
                        <span class="text-gray-500">Username:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ $sellerProfile->user->username ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Email:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ $sellerProfile->user->email ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Ngày tham gia:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ $sellerProfile->created_at->format('d/m/Y') }}</span>
                    </div>
                    @if($sellerProfile->user->phone)
                        <div>
                            <span class="text-gray-500">SĐT:</span>
                            <span class="font-medium text-gray-800 ml-1">{{ $sellerProfile->user->phone }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-6">
            <div class="bg-amber-50 rounded-lg p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l2.39 7.36H22l-6.18 4.49 2.39 7.36L12 16.72 5.79 21.2l2.39-7.36L2 9.36h7.61L12 2z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-bold text-amber-700">
                        {{ number_format($sellerProfile->rating_avg ?? 0, 1) }}
                        <span class="text-xs text-amber-600 font-normal">({{ $sellerProfile->rating_count ?? 0 }})</span>
                    </div>
                    <div class="text-xs text-amber-600">Đánh giá</div>
                </div>
            </div>

            <div class="bg-blue-50 rounded-lg p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-bold text-blue-700">{{ number_format($sellerProfile->products->count() ?? 0) }}</div>
                    <div class="text-xs text-blue-600">Sản phẩm</div>
                </div>
            </div>

            <div class="bg-emerald-50 rounded-lg p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-bold text-emerald-700">{{ number_format($sellerProfile->total_sales ?? 0) }}</div>
                    <div class="text-xs text-emerald-600">Đã bán</div>
                </div>
            </div>

            <div class="bg-purple-50 rounded-lg p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-bold text-purple-700">
                        {{ $sellerProfile->response_rate ?? 0 }}%
                    </div>
                    <div class="text-xs text-purple-600">Tỷ lệ phản hồi</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    @if(in_array($sellerProfile->seller_status, ['pending', 'active']))
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-bold text-gray-800 mb-3">Hành động</h3>

            <div class="flex flex-wrap gap-2">
                @if($sellerProfile->seller_status === 'pending')
                    <form action="{{ route('admin.sellers.approve', $sellerProfile->id) }}" method="POST"
                          onsubmit="return confirm('Duyệt người bán này?');">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Duyệt người bán
                        </button>
                    </form>
                    <form action="{{ route('admin.sellers.reject', $sellerProfile->id) }}" method="POST"
                          onsubmit="return confirm('Từ chối người bán này?');">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Từ chối
                        </button>
                    </form>
                @endif

                @if($sellerProfile->seller_status === 'active')
                    <form action="{{ route('admin.sellers.suspend', $sellerProfile->id) }}" method="POST"
                          onsubmit="return confirm('Tạm khóa người bán này?');">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-white border border-red-300 text-red-600 hover:bg-red-50 font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Tạm khóa
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif

    {{-- Products --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800">Sản phẩm</h2>
            </div>
            <span class="text-xs text-gray-500">
                <strong class="text-gray-700">{{ $sellerProfile->products->count() }}</strong> sản phẩm
            </span>
        </div>

        @if($sellerProfile->products->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($sellerProfile->products as $product)
                    @php
                        $productStatus = [
                            'active'  => ['label' => 'Đang bán',  'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                            'pending' => ['label' => 'Chờ duyệt', 'color' => 'bg-amber-50 text-amber-700 border-amber-200'],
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
                            <a href="{{ route('admin.products.show', $product->id) }}"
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
                <p class="text-gray-600 font-medium">Người bán chưa có sản phẩm</p>
            </div>
        @endif
    </div>

    {{-- Back --}}
    <div>
        <a href="{{ route('admin.sellers.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Quay lại danh sách
        </a>
    </div>

</div>
@endsection