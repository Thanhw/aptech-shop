@extends('layouts.app')
@section('title', 'Đăng sản phẩm')

@section('content')
    <div class="card" style="max-width:600px;">
        <h2>Đăng sản phẩm mới</h2>
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            @include('products._form', ['product' => null, 'categories' => $categories])
            <button class="btn btn-primary" type="submit">Đăng sản phẩm</button>
        </form>
    </div>
@endsection