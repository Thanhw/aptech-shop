@extends('layouts.admin')
@section('title', 'Thêm người dùng')

@section('admin-content')
    <div class="card" style="max-width:500px;">
        <h2>Thêm người dùng mới</h2>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            @include('admin.users._form', ['user' => null])
            <button class="btn btn-primary" type="submit">Tạo người dùng</button>
        </form>
    </div>
@endsection