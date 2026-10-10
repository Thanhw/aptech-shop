@extends('layouts.admin')
@section('title', 'Chi tiết người dùng')

@section('content')
@php
    $roleConfig = [
        'admin'     => ['label' => 'Admin',     'color' => 'bg-purple-50 text-purple-700 border-purple-200'],
        'moderator' => ['label' => 'Moderator', 'color' => 'bg-amber-50 text-amber-700 border-amber-200'],
        'user'      => ['label' => 'User',      'color' => 'bg-blue-50 text-blue-700 border-blue-200'],
    ];
    $role = $roleConfig[$user->role] ?? ['label' => $user->role, 'color' => 'bg-gray-50 text-gray-600 border-gray-200'];

    $statusConfig = [
        'active'    => ['label' => 'Hoạt động', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
        'suspended' => ['label' => 'Tạm khóa',  'color' => 'bg-amber-50 text-amber-700 border-amber-200',       'dot' => 'bg-amber-500'],
        'banned'    => ['label' => 'Bị cấm',    'color' => 'bg-red-50 text-red-700 border-red-200',             'dot' => 'bg-red-500'],
        'pending'   => ['label' => 'Chờ duyệt', 'color' => 'bg-gray-50 text-gray-700 border-gray-200',          'dot' => 'bg-gray-400'],
    ];
    $status = $statusConfig[$user->status] ?? ['label' => $user->status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200', 'dot' => 'bg-gray-400'];
@endphp

<div class="space-y-6">

    {{-- Breadcrumb + Actions --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('admin.users.index') }}" class="hover:text-orange-600 transition-colors">Người dùng</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-800 font-medium">{{ $user->username }}</span>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.users.edit', $user->id) }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Chỉnh sửa
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                Quay lại
            </a>
        </div>
    </div>

    {{-- Profile Card --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-start gap-5 flex-wrap">
            {{-- Avatar --}}
            <div class="w-20 h-20 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-3xl shrink-0 overflow-hidden">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->username }}" class="w-full h-full object-cover">
                @else
                    {{ mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1)) }}
                @endif
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap mb-2">
                    <h1 class="text-xl font-bold text-gray-800">{{ $user->username }}</h1>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full border {{ $role['color'] }}">{{ $role['label'] }}</span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full border {{ $status['color'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
                        {{ $status['label'] }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm mt-3">
                    <div>
                        <span class="text-gray-500">Email:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ $user->email }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">SĐT:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ $user->phone ?: 'Chưa cập nhật' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Họ tên:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ $user->full_name ?: '—' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Ngày tham gia:</span>
                        <span class="font-medium text-gray-800 ml-1">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Sản phẩm</div>
            <div class="text-xl font-bold text-gray-800">{{ $user->products->count() }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Đơn mua</div>
            <div class="text-xl font-bold text-gray-800">{{ $user->orders->count() }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Đơn bán</div>
            <div class="text-xl font-bold text-gray-800">{{ $user->sellerOrders->count() }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs text-gray-500 mb-1">Số dư ví</div>
            <div class="text-xl font-bold text-red-600">{{ number_format($user->wallet->balance ?? 0, 0, ',', '.') }}đ</div>
        </div>
    </div>

    {{-- Recent Products --}}
    @if($user->products->count() > 0)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200">
                <h2 class="text-sm font-bold text-gray-800">Sản phẩm gần đây</h2>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($user->products as $product)
                    <div class="flex items-center gap-4 px-5 py-3">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center shrink-0 overflow-hidden">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-gray-800 truncate">{{ $product->title }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ number_format($product->price, 0, ',', '.') }}đ · {{ $product->status }}
                            </div>
                        </div>
                        <a href="{{ route('admin.products.show', $product->id) }}" class="text-xs text-orange-600 hover:text-orange-700 font-medium shrink-0">
                            Xem →
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Recent Orders --}}
    @if($user->orders->count() > 0)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200">
                <h2 class="text-sm font-bold text-gray-800">Đơn mua gần đây</h2>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($user->orders as $order)
                    <div class="flex items-center justify-between px-5 py-3 gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-gray-800 truncate">{{ $order->order_code }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-sm font-bold text-red-600">{{ number_format(round($order->total_amount), 0, ',', '.') }}đ</div>
                            <div class="text-[10px] text-gray-400">{{ $order->status }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection