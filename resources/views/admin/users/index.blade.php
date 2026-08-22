@extends('layouts.admin')
@section('title', 'Quản lý người dùng')

@section('admin-content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 style="margin:0;">Danh sách người dùng</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Thêm người dùng</a>
    </div>

    <form method="GET" style="margin-bottom:12px;">
        <input type="text" name="keyword" placeholder="Tìm theo tên/email..." value="{{ request('keyword') }}" style="max-width:300px;">
    </form>

    <table>
        <thead>
            <tr><th>Tên</th><th>Email</th><th>Vai trò</th><th>SĐT</th><th>VIP</th><th></th></tr>
        </thead>
        <tbody>
        @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->role }}</td>
                <td>{{ $u->phone ?? '—' }}</td>
                <td>{{ $u->is_vip ? '✅' : '—' }}</td>
                <td>
                    <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-secondary">Sửa</a>
                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display:inline"
                          onsubmit="return confirm('Xóa người dùng này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div style="margin-top:20px;">{{ $users->links() }}</div>
@endsection