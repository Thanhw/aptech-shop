@extends('layouts.admin')
@section('title', 'Quản lý sản phẩm')

@section('content')
<div class="space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Quản lý sản phẩm</h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Tổng <strong class="text-gray-700">{{ $products->total() }}</strong> sản phẩm
            </p>
        </div>
    </div>

    {{-- ==================== STATS ==================== --}}
    @php
        $stats = [
            'pending' => \App\Models\Product::where('status', 'pending')->count(),
            'active'  => \App\Models\Product::where('status', 'active')->count(),
            'sold'    => \App\Models\Product::where('status', 'sold')->count(),
            'hidden'  => \App\Models\Product::where('status', 'hidden')->count(),
        ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Chờ duyệt</div>
                    <div class="text-lg font-bold text-amber-600">{{ $stats['pending'] }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đang bán</div>
                    <div class="text-lg font-bold text-emerald-600">{{ $stats['active'] }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đã bán</div>
                    <div class="text-lg font-bold text-indigo-600">{{ $stats['sold'] }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Đã ẩn</div>
                    <div class="text-lg font-bold text-red-600">{{ $stats['hidden'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== FILTER ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap gap-3 items-end">

            {{-- Search --}}
            <div class="flex-1 min-w-[240px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Tìm kiếm</label>
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="keyword"
                           value="{{ request('keyword') }}"
                           placeholder="Tìm tên sản phẩm..."
                           class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                </div>
            </div>

            {{-- Status --}}
            <div class="min-w-[180px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5">Trạng thái</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-orange-500 bg-white">
                    <option value="">Tất cả trạng thái</option>
                    <option value="draft"    {{ request('status') === 'draft'    ? 'selected' : '' }}>Nháp</option>
                    <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Đang bán</option>
                    <option value="sold"     {{ request('status') === 'sold'     ? 'selected' : '' }}>Đã bán</option>
                    <option value="expired"  {{ request('status') === 'expired'  ? 'selected' : '' }}>Hết hạn</option>
                    <option value="hidden"   {{ request('status') === 'hidden'   ? 'selected' : '' }}>Đã ẩn</option>
                </select>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Lọc
                </button>
                @if(request()->hasAny(['keyword', 'status']))
                    <a href="{{ route('admin.products.index') }}"
                       class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Xóa lọc
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ==================== TABLE ==================== --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Sản phẩm</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Người đăng</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Danh mục</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Giá</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Trạng thái</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wide">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $p)
                        @php
                            $statusClasses = [
                                'draft'   => 'bg-gray-50 text-gray-600 border-gray-200',
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'active'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'sold'    => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'expired' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'hidden'  => 'bg-red-50 text-red-600 border-red-200',
                            ];
                            $statusLabels = [
                                'draft'   => 'Nháp',
                                'pending' => 'Chờ duyệt',
                                'active'  => 'Đang bán',
                                'sold'    => 'Đã bán',
                                'expired' => 'Hết hạn',
                                'hidden'  => 'Đã ẩn',
                            ];
                        @endphp

                        <tr class="hover:bg-gray-50 transition-colors">
                            {{-- Product --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.products.show', $p->id) }}"
                                       class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden shrink-0">
                                        @if($p->images->first())
                                            <img src="{{ asset('storage/' . $p->images->first()->path) }}"
                                                 alt="{{ $p->title }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.products.show', $p->id) }}"
                                           class="text-sm font-medium text-gray-800 hover:text-orange-600 transition-colors line-clamp-2">
                                            {{ $p->title }}
                                        </a>
                                        <div class="text-xs text-gray-400 mt-0.5">#{{ $p->id }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Seller --}}
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-700">{{ $p->seller->username ?? '—' }}</div>
                                <div class="text-xs text-gray-400">{{ $p->seller->email ?? '' }}</div>
                            </td>

                            {{-- Category --}}
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $p->category->name ?? '—' }}
                            </td>

                            {{-- Price --}}
                            <td class="px-4 py-3 text-sm font-semibold text-gray-800">
                                {{ number_format($p->price, 0, ',', '.') }}đ
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border {{ $statusClasses[$p->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                    {{ $statusLabels[$p->status] ?? $p->status }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.products.show', $p->id) }}"
                                       class="w-8 h-8 rounded-lg hover:bg-blue-50 flex items-center justify-center text-gray-400 hover:text-blue-600 transition-colors"
                                       title="Xem chi tiết">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    @if($p->status === 'pending')
                                        <form action="{{ route('admin.products.approve', $p->id) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-8 h-8 rounded-lg hover:bg-emerald-50 flex items-center justify-center text-gray-400 hover:text-emerald-600 transition-colors"
                                                    title="Duyệt">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.products.edit', $p->id) }}"
                                       class="w-8 h-8 rounded-lg hover:bg-orange-50 flex items-center justify-center text-gray-400 hover:text-orange-600 transition-colors"
                                       title="Chỉnh sửa">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Xóa sản phẩm này? Hành động không thể hoàn tác.');">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors"
                                                title="Xóa">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-16 text-center">
                                <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-gray-50 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium">Không có sản phẩm nào</p>
                                <p class="text-sm text-gray-400 mt-1">Thử thay đổi bộ lọc hoặc từ khóa</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

</div>
@endsection