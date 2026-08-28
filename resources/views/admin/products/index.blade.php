@extends('layouts.admin')
@section('title', 'Quản lý sản phẩm')

@section('admin-content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">Tất cả sản phẩm</h1>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="keyword" placeholder="Tìm tên sản phẩm..." value="{{ request('keyword') }}"
               class="w-56 !border !border-gray-300 rounded-lg px-3 py-2 text-sm">
        <select name="status" class="w-48 !border !border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">Tất cả trạng thái</option>
            <option value="pending" @selected(request('status')==='pending')>Chờ duyệt</option>
            <option value="active" @selected(request('status')==='active')>Đang hiển thị</option>
            <option value="sold" @selected(request('status')==='sold')>Đã bán</option>
            <option value="hidden" @selected(request('status')==='hidden')>Đã ẩn</option>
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
                    <th class="px-5 py-3 font-medium">Trạng thái</th>
                    <th class="px-5 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr class="border-t border-gray-50">
                        <td class="px-5 py-3 text-gray-800 font-medium">{{ $p->title }}</td>
                        <td class="px-5 py-3 text-gray-600">
                            {{ $p->seller->name ?? '—' }}
                            <div class="text-xs text-gray-400">{{ $p->seller->email ?? '' }}</div>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $p->category->name ?? '—' }}</td>
                        <td class="px-5 py-3">
                            <span @class([
                                'text-xs font-semibold px-2.5 py-1 rounded-full',
                                'bg-green-50 text-green-700' => $p->status === 'active',
                                'bg-amber-50 text-amber-700' => $p->status === 'pending',
                                'bg-indigo-50 text-indigo-700' => $p->status === 'sold',
                                'bg-gray-100 text-gray-500' => !in_array($p->status, ['active', 'pending', 'sold']),
                            ])>
                                {{ $p->status_label }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                @if($p->status === 'pending')
                                    <form action="{{ route('admin.products.approve', $p->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-sm font-medium text-white bg-orange-500 hover:bg-orange-600 px-3 py-1.5 rounded-lg">
                                            Duyệt
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.products.edit', $p->id) }}"
                                   class="text-sm font-medium text-gray-600 hover:text-orange-600 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-orange-300">
                                    Sửa
                                </a>
                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-100 hover:border-red-300">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection