@extends('layouts.admin')
@section('title', 'Quản lý danh mục')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h1 class="text-xl font-bold text-gray-800">Danh mục</h1>
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2.5 rounded-full w-fit">
            <span>+</span> Thêm danh mục
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 text-xs bg-gray-50">
                    <th class="px-5 py-3 font-medium">Danh mục</th>
                    <th class="px-5 py-3 font-medium">Danh mục cha</th>
                    <th class="px-5 py-3 font-medium">Số sản phẩm</th>
                    <th class="px-5 py-3 font-medium">Thứ tự</th>
                    <th class="px-5 py-3 font-medium">Trạng thái</th>
                    <th class="px-5 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr class="border-t border-gray-50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" 
                                         alt="{{ $category->name }}"
                                         class="w-10 h-10 object-cover rounded-lg">
                                @else
                                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">📦</div>
                                @endif
                                <div>
                                    <div class="text-gray-800 font-medium">{{ $category->name }}</div>
                                    @if($category->children->count() > 0)
                                        <div class="text-xs text-gray-400">{{ $category->children->count() }} danh mục con</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-gray-600">
                            {{ $category->parent->name ?? '—' }}
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $category->products_count ?? 0 }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $category->sort_order }}</td>
                        <td class="px-5 py-3">
                            @php
                                $statusClasses = [
                                    'active' => 'bg-green-50 text-green-700',
                                    'inactive' => 'bg-gray-100 text-gray-500',
                                ];
                                $statusLabels = [
                                    'active' => 'Đang hiển thị',
                                    'inactive' => 'Đã ẩn',
                                ];
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusClasses[$category->status] ?? 'bg-gray-100 text-gray-500' }}">
                                {{ $statusLabels[$category->status] ?? $category->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="text-sm font-medium text-gray-600 hover:text-orange-600 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-orange-300">
                                    Sửa
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Xóa danh mục này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-100 hover:border-red-300">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center text-gray-500">Không có danh mục nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection