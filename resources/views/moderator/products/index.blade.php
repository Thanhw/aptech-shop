@extends('layouts.moderator')
@section('title', 'Duyệt sản phẩm')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-bold text-gray-800">Duyệt sản phẩm</h1>
        <p class="text-xs text-gray-500 mt-0.5">Kiểm duyệt sản phẩm trước khi hiển thị công khai</p>
    </div>

    {{-- Stats theo status --}}
    @php
    $stats = [
    'pending' => \App\Models\Product::where('status', 'pending')->count(),
    'active' => \App\Models\Product::where('status', 'active')->count(),
    'hidden' => \App\Models\Product::where('status', 'hidden')->count(),
    'all' => \App\Models\Product::count(),
    ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('moderator.products.index', ['status' => 'all']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'all' ? 'border-blue-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Tất cả</div>
                    <div class="text-lg font-bold text-blue-600">{{ number_format($stats['all']) }}</div>
                </div>
            </div>
        </a>

        <a href="{{ route('moderator.products.index', ['status' => 'pending']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'pending' ? 'border-amber-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Chờ duyệt</div>
                    <div class="text-lg font-bold text-amber-600">{{ number_format($stats['pending']) }}</div>
                </div>
            </div>
        </a>

        <a href="{{ route('moderator.products.index', ['status' => 'active']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'active' ? 'border-emerald-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đang bán</div>
                    <div class="text-lg font-bold text-emerald-600">{{ number_format($stats['active']) }}</div>
                </div>
            </div>
        </a>

        <a href="{{ route('moderator.products.index', ['status' => 'hidden']) }}"
            class="bg-white rounded-xl border-2 {{ $status === 'hidden' ? 'border-red-400 shadow-md' : 'border-gray-200' }} p-4 hover:shadow-md transition-all">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đã ẩn</div>
                    <div class="text-lg font-bold text-red-600">{{ number_format($stats['hidden']) }}</div>
                </div>
            </div>
        </a>

    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('moderator.products.index') }}" class="flex flex-wrap gap-3 items-end">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="flex-1 min-w-[240px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Tìm kiếm</label>
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search"
                        value="{{ request('search') }}"
                        placeholder="Tìm tên sản phẩm..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Lọc
                </button>
                @if(request()->hasAny(['search']))
                <a href="{{ route('moderator.products.index', ['status' => $status]) }}"
                    class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Xóa lọc
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if($products->isEmpty())
        <div class="py-20 text-center">
            <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-gray-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <p class="text-gray-600 font-medium">Không có sản phẩm nào</p>
            <p class="text-sm text-gray-400 mt-1">Không có sản phẩm ở trạng thái này</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Sản phẩm</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Người bán</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Danh mục</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Giá</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Trạng thái</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wide">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($products as $product)
                    @php
                    $statusConfig = [
                    'pending' => ['label' => 'Chờ duyệt', 'color' => 'bg-amber-50 text-amber-700 border-amber-200'],
                    'active' => ['label' => 'Đang bán', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                    'hidden' => ['label' => 'Đã ẩn', 'color' => 'bg-red-50 text-red-600 border-red-200'],
                    'draft' => ['label' => 'Nháp', 'color' => 'bg-gray-50 text-gray-600 border-gray-200'],
                    'sold' => ['label' => 'Đã bán', 'color' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
                    ];
                    $sc = $statusConfig[$product->status] ?? ['label' => $product->status, 'color' => 'bg-gray-50 text-gray-600 border-gray-200'];
                    @endphp

                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                                    @if($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                        alt="{{ $product->title }}"
                                        class="w-full h-full object-cover">
                                    @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('moderator.products.show', $product->id) }}"
                                        class="text-sm font-medium text-gray-800 hover:text-blue-600 transition-colors line-clamp-2">
                                        {{ $product->title }}
                                    </a>
                                    <div class="text-xs text-gray-400 mt-0.5">#{{ $product->id }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-700">{{ $product->seller->username ?? '—' }}</div>
                        </td>

                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-700">{{ $product->category->name ?? '—' }}</div>
                        </td>

                        <td class="px-4 py-3">
                            <div class="text-sm font-bold text-red-600">
                                {{ number_format(round($product->price), 0, ',', '.') }}đ
                            </div>
                        </td>

                        <td class="px-4 py-3">
                            <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $sc['color'] }}">
                                {{ $sc['label'] }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1">
                                {{-- View --}}
                                <a href="{{ route('moderator.products.show', $product->id) }}"
                                    class="w-8 h-8 rounded-lg hover:bg-blue-50 flex items-center justify-center text-gray-400 hover:text-blue-600 transition-colors"
                                    title="Xem chi tiết">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                {{-- Approve --}}
                                @if($product->status === 'pending')
                                <form action="{{ route('moderator.products.approve', $product->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Duyệt sản phẩm này?');">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-lg hover:bg-emerald-50 flex items-center justify-center text-gray-400 hover:text-emerald-600 transition-colors"
                                        title="Duyệt">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </form>
                                <form action="{{ route('moderator.products.reject', $product->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Từ chối sản phẩm này?');">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors"
                                        title="Từ chối">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>
                                @endif

                                {{-- Hide --}}
                                @if($product->status === 'active')
                                <form action="{{ route('moderator.products.hide', $product->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Ẩn sản phẩm này?');">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors"
                                        title="Ẩn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </form>
                                @endif

                                {{-- Restore --}}
                                @if($product->status === 'hidden')
                                <form action="{{ route('moderator.products.restore', $product->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Mở lại sản phẩm này?');">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-lg hover:bg-emerald-50 flex items-center justify-center text-gray-400 hover:text-emerald-600 transition-colors"
                                        title="Mở lại">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
            {{ $products->appends(request()->query())->links() }}
        </div>
        @endif
        @endif
    </div>

</div>
@endsection