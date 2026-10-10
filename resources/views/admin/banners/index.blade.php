@extends('layouts.admin')
@section('title', 'Quản lý banner')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">🖼️ Quản lý banner</h1>
        <a href="{{ route('admin.banners.create') }}" 
           class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-full transition-colors">
            + Thêm banner
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($banners->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Chưa có banner nào.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($banners as $banner)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="aspect-video bg-gray-100 relative">
                        <img src="{{ asset('storage/' . $banner->image) }}" 
                             alt="{{ $banner->title }}"
                             class="w-full h-full object-cover">
                        <span class="absolute top-2 right-2 px-2 py-1 rounded-full text-xs font-medium 
                            {{ $banner->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $banner->status === 'active' ? 'Hoạt động' : 'Ẩn' }}
                        </span>
                    </div>
                    
                    <div class="p-4">
                        <div class="font-semibold text-gray-800">{{ $banner->title }}</div>
                        <div class="text-xs text-gray-500 mt-1">
                            Vị trí: {{ $banner->position }}
                        </div>
                        <div class="flex items-center gap-2 mt-3">
                            <a href="{{ route('admin.banners.edit', $banner) }}" 
                               class="flex-1 text-center text-sm text-blue-600 border border-blue-200 rounded-lg py-2 hover:bg-blue-50">
                                ✏️ Sửa
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="flex-1"
                                  onsubmit="return confirm('Xóa banner này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-sm text-red-500 border border-red-200 rounded-lg py-2 hover:bg-red-50">
                                    🗑️ Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-6">{{ $banners->links() }}</div>
    @endif
</div>
@endsection