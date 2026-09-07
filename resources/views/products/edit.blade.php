@extends('layouts.app')
@section('title', 'Sửa sản phẩm - Kênh người bán')

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0 max-w-2xl">
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <h1 class="text-xl font-bold text-gray-800 mb-5">Sửa sản phẩm</h1>
                
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Ảnh sản phẩm hiện tại --}}
                <div class="mb-6">
                    <h2 class="text-sm font-semibold text-gray-700 mb-3">🖼️ Ảnh sản phẩm hiện tại</h2>
                    
                    @if($product->images->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                            @foreach($product->images as $image)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $image->path) }}" 
                                         alt="{{ $image->alt_text ?? $product->title }}"
                                         class="w-full aspect-square object-cover rounded-lg border 
                                                {{ $image->is_primary ? 'border-orange-500 border-2' : 'border-gray-200' }}">
                                    
                                    @if($image->is_primary)
                                        <span class="absolute top-2 left-2 bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                            ẢNH CHÍNH
                                        </span>
                                    @endif
                                    
                                    <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        @if(!$image->is_primary)
                                            <form action="{{ route('seller.products.images.primary', [$product, $image]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white text-[10px] px-2 py-1 rounded" title="Đặt làm ảnh chính">
                                                    ⭐
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <form action="{{ route('seller.products.images.destroy', [$product, $image]) }}" method="POST"
                                              onsubmit="return confirm('Xóa ảnh này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-[10px] px-2 py-1 rounded" title="Xóa ảnh">
                                                ✕
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 bg-gray-50 rounded-lg text-gray-500 text-sm">
                            Chưa có ảnh nào.
                        </div>
                    @endif
                </div>

                {{-- Form sửa sản phẩm --}}
                <form method="POST" action="{{ route('seller.products.update', $product->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    @include('products._form', ['product' => $product, 'categories' => $categories])
                    
                    {{-- Thêm ảnh mới --}}
                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">📤 Thêm ảnh mới</label>
                        <input type="file" name="images[]" multiple accept="image/*"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
                        <p class="text-xs text-gray-400 mt-1">Có thể chọn nhiều ảnh. JPG, PNG (tối đa 2MB/ảnh)</p>
                    </div>
                    
                    <button type="submit"
                            class="mt-6 w-full sm:w-auto bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-6 py-2.5 rounded-full transition-colors">
                        Lưu thay đổi
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection