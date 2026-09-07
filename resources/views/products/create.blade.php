@extends('layouts.app')
@section('title', 'Đăng sản phẩm - Kênh người bán')

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0 max-w-2xl">
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <h1 class="text-xl font-bold text-gray-800 mb-5">Đăng sản phẩm mới</h1>
                <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('products._form', ['product' => null, 'categories' => $categories])
                    
                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Hình ảnh sản phẩm</label>
                        <input type="file" name="images[]" multiple accept="image/*"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
                        <p class="text-xs text-gray-400 mt-1">Có thể chọn nhiều ảnh (JPEG, PNG, GIF)</p>
                    </div>
                    
                    <button type="submit"
                            class="mt-6 w-full sm:w-auto bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-6 py-2.5 rounded-full transition-colors">
                        Đăng sản phẩm
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection