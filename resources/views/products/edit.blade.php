@extends('layouts.app')
@section('title', 'Sửa sản phẩm - Kênh người bán')

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">
        @include('seller.partials.sidebar')

        <div class="flex-1 min-w-0 max-w-2xl">
            <div class="bg-white rounded-xl border border-gray-100 p-6">
                <h1 class="text-xl font-bold text-gray-800 mb-5">Sửa sản phẩm</h1>
                <form method="POST" action="{{ route('products.update', $product->id) }}">
                    @csrf
                    @method('PUT')
                    @include('products._form', ['product' => $product, 'categories' => $categories, 'provinces' => $provinces])
                    <button type="submit"
                            class="mt-6 w-full sm:w-auto bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-6 py-2.5 rounded-full transition-colors">
                        Lưu thay đổi
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection