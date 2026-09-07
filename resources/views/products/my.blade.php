@extends('layouts.app')

@section('title', 'Quản lý sản phẩm - Kênh người bán')

@section('content')

<div class="flex flex-col lg:flex-row gap-6">

    {{-- SIDEBAR --}}
    @include('seller.partials.sidebar')

    {{-- CONTENT --}}
    <div class="flex-1 min-w-0">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">

            <h1 class="text-xl font-bold text-gray-800">
                Quản lý sản phẩm
            </h1>

            <a href="{{ route('products.create') }}"
               class="inline-flex items-center gap-1.5
                      bg-orange-500 hover:bg-orange-600
                      text-white font-semibold text-sm
                      px-4 py-2.5 rounded-full
                      transition-colors w-fit">

                <span class="text-lg">+</span>

                Đăng sản phẩm mới

            </a>

        </div>


        {{-- THÔNG BÁO THÀNH CÔNG --}}
        @if(session('success'))

            <div class="mb-5 rounded-xl
                        bg-green-50
                        border border-green-200
                        text-green-700
                        px-4 py-3 text-sm">

                {{ session('success') }}

            </div>

        @endif


        {{-- THÔNG BÁO LỖI --}}
        @if(session('error'))

            <div class="mb-5 rounded-xl
                        bg-red-50
                        border border-red-200
                        text-red-700
                        px-4 py-3 text-sm">

                {{ session('error') }}

            </div>

        @endif


        {{-- THỐNG KÊ --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">

            {{-- TỔNG --}}
            <div class="bg-white rounded-xl
                        border border-gray-100 p-4">

                <div class="text-2xl font-bold text-gray-800">
                    {{ $stats['total'] ?? 0 }}
                </div>

                <div class="text-xs text-gray-500 mt-0.5">
                    Tổng tin đăng
                </div>

            </div>


            {{-- ACTIVE --}}
            <div class="bg-white rounded-xl
                        border border-gray-100 p-4">

                <div class="text-2xl font-bold text-green-600">
                    {{ $stats['active'] ?? 0 }}
                </div>

                <div class="text-xs text-gray-500 mt-0.5">
                    Đang hiển thị
                </div>

            </div>


            {{-- PENDING --}}
            <div class="bg-white rounded-xl
                        border border-gray-100 p-4">

                <div class="text-2xl font-bold text-amber-600">
                    {{ $stats['pending'] ?? 0 }}
                </div>

                <div class="text-xs text-gray-500 mt-0.5">
                    Chờ duyệt
                </div>

            </div>


            {{-- SOLD --}}
            <div class="bg-white rounded-xl
                        border border-gray-100 p-4">

                <div class="text-2xl font-bold text-indigo-600">
                    {{ $stats['sold'] ?? 0 }}
                </div>

                <div class="text-xs text-gray-500 mt-0.5">
                    Đã bán
                </div>

            </div>

        </div>


        {{-- TAB LỌC --}}
        @php

            $currentTab = request('status', '');

            $tabs = [
                ''        => 'Tất cả',
                'active'  => 'Đang hiển thị',
                'pending' => 'Chờ duyệt',
                'sold'    => 'Đã bán',
                'hidden'  => 'Đã ẩn',
            ];

        @endphp


        <div class="flex gap-2 overflow-x-auto pb-1 mb-4">

            @foreach($tabs as $value => $label)

                <a href="{{ route(
                    'products.my',
                    $value
                        ? ['status' => $value]
                        : []
                ) }}"
                   class="shrink-0
                          px-4 py-1.5
                          rounded-full
                          text-sm
                          font-medium
                          border
                          {{ $currentTab === $value
                              ? 'bg-orange-500 text-white border-orange-500'
                              : 'bg-white text-gray-700 border-gray-200 hover:border-orange-400'
                          }}">

                    {{ $label }}

                </a>

            @endforeach

        </div>


        {{-- DANH SÁCH SẢN PHẨM --}}
        <div class="bg-white rounded-xl
                    border border-gray-100
                    overflow-hidden">

            @forelse($products as $p)

                <div class="flex items-center gap-4 p-4
                            {{ !$loop->last
                                ? 'border-b border-gray-100'
                                : ''
                            }}">


                    {{-- ẢNH SẢN PHẨM --}}
                    <div class="w-16 h-16 rounded-lg
                                bg-gray-100
                                shrink-0
                                flex items-center
                                justify-center
                                overflow-hidden">

                        @if($p->images && $p->images->count() > 0)

                            @php
                                $image = $p->images->first();
                            @endphp

                            <img
                                src="{{ asset('storage/' . $image->path) }}"
                                alt="{{ $p->title }}"
                                class="w-full h-full object-cover"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <span class="text-2xl hidden">
                                📦
                            </span>

                        @else

                            <span class="text-2xl">
                                📦
                            </span>

                        @endif

                    </div>


                    {{-- THÔNG TIN SẢN PHẨM --}}
                    <div class="flex-1 min-w-0">

                        {{-- TÊN --}}
                        <div class="text-sm font-semibold
                                    text-gray-800
                                    line-clamp-1">

                            {{ $p->title }}

                        </div>


                        {{-- GIÁ --}}
                        <div class="flex items-center
                                    flex-wrap gap-2 mt-1">

                            @if(
                                $p->discount_percent &&
                                $p->price !== null
                            )

                                {{-- GIÁ SAU GIẢM --}}
                                <span class="text-red-600
                                             font-bold text-sm">

                                    {{ number_format(
                                        $p->price *
                                        (100 - $p->discount_percent) /
                                        100
                                    ) }}đ

                                </span>


                                {{-- GIÁ GỐC --}}
                                <span class="text-gray-400
                                             text-xs
                                             line-through">

                                    {{ number_format($p->price) }}đ

                                </span>


                                {{-- PHẦN TRĂM GIẢM --}}
                                <span class="text-[11px]
                                             font-bold
                                             text-white
                                             bg-red-500
                                             px-1.5
                                             py-0.5
                                             rounded">

                                    -{{ $p->discount_percent }}%

                                </span>

                            @elseif($p->price !== null)

                                <span class="text-red-600
                                             font-bold text-sm">

                                    {{ number_format($p->price) }}đ

                                </span>

                            @else

                                <span class="text-gray-500
                                             text-sm">

                                    Liên hệ

                                </span>

                            @endif

                        </div>


                        {{-- LƯỢT XEM + THỜI GIAN --}}
                        <div class="text-xs text-gray-400 mt-1">

                            👁️ {{ $p->views ?? 0 }} lượt xem

                            @if($p->created_at)
                                · {{ $p->created_at->diffForHumans() }}
                            @endif

                        </div>

                    </div>


                    {{-- TRẠNG THÁI --}}
                    @php

                        $statusLabel = [
                            'active'  => 'Đang hiển thị',
                            'pending' => 'Chờ duyệt',
                            'sold'    => 'Đã bán',
                            'hidden'  => 'Đã ẩn',
                        ];

                        $statusClass = [
                            'active' =>
                                'bg-green-50 text-green-700',

                            'pending' =>
                                'bg-amber-50 text-amber-700',

                            'sold' =>
                                'bg-indigo-50 text-indigo-700',

                            'hidden' =>
                                'bg-gray-100 text-gray-500',
                        ];

                    @endphp


                    <span class="text-xs
                                 font-semibold
                                 px-2.5 py-1
                                 rounded-full
                                 shrink-0
                                 {{ $statusClass[$p->status]
                                    ?? 'bg-gray-100 text-gray-500'
                                 }}">

                        {{ $statusLabel[$p->status]
                            ?? $p->status
                        }}

                    </span>


                    {{-- NÚT SỬA + XÓA --}}
                    <div class="flex items-center gap-2 shrink-0">

                        {{-- SỬA --}}
                        <a href="{{ route(
                            'products.edit',
                            $p->id
                        ) }}"
                           class="text-sm
                                  font-medium
                                  text-gray-600
                                  px-3 py-1.5
                                  rounded-lg
                                  border
                                  border-gray-200
                                  hover:border-orange-400
                                  hover:text-orange-500
                                  transition">

                            Sửa

                        </a>


                        {{-- XÓA --}}
                        <form
                            action="{{ route(
                                'products.destroy',
                                $p->id
                            ) }}"
                            method="POST"
                            onsubmit="return confirm(
                                'Bạn có chắc muốn xóa sản phẩm này không?'
                            )"
                        >

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                class="text-sm
                                       font-medium
                                       text-red-600
                                       px-3 py-1.5
                                       rounded-lg
                                       border
                                       border-red-200
                                       hover:bg-red-50
                                       hover:border-red-400
                                       transition">

                                Xóa

                            </button>

                        </form>

                    </div>

                </div>

            @empty

                {{-- KHÔNG CÓ SẢN PHẨM --}}
                <div class="py-16 text-center">

                    <div class="text-4xl mb-3">
                        📦
                    </div>

                    <div class="text-gray-500">

                        @if($currentTab)
                            Không có sản phẩm nào ở trạng thái
                            "{{ $tabs[$currentTab] ?? $currentTab }}".
                        @else
                            Bạn chưa có sản phẩm nào.
                        @endif

                    </div>

                    <a href="{{ route('products.create') }}"
                       class="inline-block
                              mt-4
                              bg-orange-500
                              hover:bg-orange-600
                              text-white
                              px-5 py-2
                              rounded-full
                              text-sm
                              font-semibold">

                        + Đăng sản phẩm

                    </a>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection