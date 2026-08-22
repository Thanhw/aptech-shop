@extends('layouts.app')
@section('title', 'Sửa sản phẩm')

@section('content')
    <div class="card" style="max-width:600px;">
        <h2>Sửa sản phẩm</h2>
        <form method="POST" action="{{ route('products.update', $product->id) }}">
            @csrf
            @method('PUT')
            @include('products._form', ['product' => $product, 'categories' => $categories])
            <button class="btn btn-primary" type="submit">Lưu thay đổi</button>
        </form>
    </div>
@endsection