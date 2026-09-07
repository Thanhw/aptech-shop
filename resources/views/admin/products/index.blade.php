@extends('layouts.admin')
@section('title', 'Quản lý sản phẩm')

@section('content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">Tất cả sản phẩm</h1>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="keyword" placeholder="Tìm tên sản phẩm..." value="{{ request('keyword') }}"
               class="w-56 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500">
        <select name="status" class="w-48 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500">
            <option value="">Tất cả trạng thái</option>
            <option value="draft" @selected(request('status') === 'draft')>Nháp</option>
            <option value="pending" @selected(request('status') === 'pending')>Chờ duyệt</option>
            <option value="active" @selected(request('status') === 'active')>Đang hiển thị</option>
            <option value="sold" @selected(request('status') === 'sold')>Đã bán</option>
            <option value="expired" @selected(request('status') === 'expired')>Hết hạn</option>
            <option value="hidden" @selected(request('status') === 'hidden')>Đã ẩn</option>
        </select>
        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-5 py-2 rounded-lg transition-colors">
            Lọc
        </button>
    </form>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 text-xs bg-gray-50">
                    <th class="px-5 py-3 font-medium">Tên</th>
                    <th class="px-5 py-3 font-medium">Người đăng</th>
                    <th class="px-5 py-3 font-medium">Danh mục</th>
                    <th class="px-5 py-3 font-medium">Giá</th>
                    <th class="px-5 py-3 font-medium">Trạng thái</th>
                    <th class="px-5 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                    <tr class="border-t border-gray-50 hover:bg-gray-50 cursor-pointer" 
                        onclick="window.location='{{ route('admin.products.show', $p->id) }}'">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if($p->images->first())
                                    <img src="{{ asset('storage/' . $p->images->first()->path) }}" 
                                         alt="{{ $p->title }}"
                                         class="w-10 h-10 object-cover rounded-lg">
                                @else
                                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">📦</div>
                                @endif
                                <div>
                                    <a href="{{ route('admin.products.show', $p->id) }}" 
                                       class="text-gray-800 font-medium hover:text-orange-600 transition-colors">
                                        {{ $p->title }}
                                    </a>
                                    <div class="text-xs text-gray-400">#{{ $p->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-gray-600">
                            {{ $p->seller->username ?? '—' }}
                            <div class="text-xs text-gray-400">{{ $p->seller->email ?? '' }}</div>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $p->category->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-600 font-medium">{{ number_format($p->price) }}đ</td>
                        <td class="px-5 py-3">
                            @php
                                $statusClasses = [
                                    'draft' => 'bg-gray-100 text-gray-600',
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'active' => 'bg-green-50 text-green-700',
                                    'sold' => 'bg-indigo-50 text-indigo-700',
                                    'expired' => 'bg-purple-50 text-purple-700',
                                    'hidden' => 'bg-red-50 text-red-600',
                                ];
                                $statusLabels = [
                                    'draft' => 'Nháp',
                                    'pending' => 'Chờ duyệt',
                                    'active' => 'Đang bán',
                                    'sold' => 'Đã bán',
                                    'expired' => 'Hết hạn',
                                    'hidden' => 'Đã ẩn',
                                ];
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusClasses[$p->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $statusLabels[$p->status] ?? $p->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3" onclick="event.stopPropagation()">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.products.show', $p->id) }}"
                                   class="text-sm font-medium text-blue-600 hover:text-blue-800 px-3 py-1.5 rounded-lg border border-blue-200 hover:border-blue-300">
                                    👁️ Xem
                                </a>
                                
                                @if($p->status === 'pending')
                                    <form action="{{ route('admin.products.approve', $p->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-sm font-medium text-white bg-green-500 hover:bg-green-600 px-3 py-1.5 rounded-lg">
                                            Duyệt
                                        </button>
                                    </form>
                                @endif
                                
                                <a href="{{ route('admin.products.edit', $p->id) }}"
                                   class="text-sm font-medium text-gray-600 hover:text-orange-600 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-orange-300">
                                    ✏️ Sửa
                                </a>
                                
                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-100 hover:border-red-300">
                                        🗑️ Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center text-gray-500">
                            Không có sản phẩm nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection