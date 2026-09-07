@extends('layouts.admin')
@section('title', 'Quản lý danh mục')

@section('content')
    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h1 class="text-xl font-bold text-gray-800">🗂️ Quản lý danh mục</h1>
            <a href="{{ route('admin.categories.create') }}" 
               class="bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-4 py-2 rounded-full transition-colors">
                + Thêm danh mục
            </a>
        </div>

        @if(session('success'))
            <div class="mx-6 mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        @if($categories->isEmpty())
            <div class="py-16 text-center text-gray-500">
                Chưa có danh mục nào.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 text-left">
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">ID</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Ảnh</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Tên danh mục</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Danh mục cha</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Sản phẩm</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Trạng thái</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-700">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($categories as $category)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $category->id }}</td>
                                <td class="px-6 py-3">
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden">
                                        @if($category->image)
                                            <img src="{{ asset('storage/' . $category->image) }}" 
                                                 alt="{{ $category->name }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            📦
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-3">
                                    <div class="text-sm font-medium text-gray-800">{{ $category->name }}</div>
                                    @if($category->children->count() > 0)
                                        <div class="text-xs text-gray-400 mt-1">
                                            {{ $category->children->count() }} danh mục con
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">
                                    {{ $category->parent_id ? 'Có' : 'Gốc' }}
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $category->products_count }}</td>
                                <td class="px-6 py-3">
                                    @if($category->status === 'active')
                                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Hoạt động</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Ẩn</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.categories.edit', $category) }}" 
                                           class="text-sm text-blue-600 hover:text-blue-800">Sửa</a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                              onsubmit="return confirm('Xóa danh mục này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-500 hover:text-red-700">Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            
                            {{-- Hiển thị danh mục con --}}
                            @foreach($category->children as $child)
                                <tr class="hover:bg-gray-50 bg-gray-50/50">
                                    <td class="px-6 py-3 text-sm text-gray-600">{{ $child->id }}</td>
                                    <td class="px-6 py-3">
                                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden">
                                            @if($child->image)
                                                <img src="{{ asset('storage/' . $child->image) }}" 
                                                     alt="{{ $child->name }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                📦
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="text-sm font-medium text-gray-700">↳ {{ $child->name }}</div>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-gray-600">{{ $category->name }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-600">{{ $child->products_count ?? 0 }}</td>
                                    <td class="px-6 py-3">
                                        @if($child->status === 'active')
                                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Hoạt động</span>
                                        @else
                                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Ẩn</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.categories.edit', $child) }}" 
                                               class="text-sm text-blue-600 hover:text-blue-800">Sửa</a>
                                            <form action="{{ route('admin.categories.destroy', $child) }}" method="POST"
                                                  onsubmit="return confirm('Xóa danh mục này?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm text-red-500 hover:text-red-700">Xóa</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection