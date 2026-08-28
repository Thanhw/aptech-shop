@extends('layouts.admin')
@section('title', 'Sửa người dùng')

@section('admin-content')
    <div class="card" style="max-width:500px;">
        <h2>Sửa người dùng</h2>
        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['user' => $user])
            <button class="btn btn-primary" type="submit">Lưu thay đổi</button>
        </form>
    </div>
@endsection