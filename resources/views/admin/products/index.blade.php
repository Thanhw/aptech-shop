@extends('layouts.admin')
@section('title', 'Quản lý sản phẩm')

@section('admin-content')
    <h2>Tất cả sản phẩm</h2>

    <form method="GET" style="display:flex; gap:8px; margin-bottom:12px;">
        <input type="text" name="keyword" placeholder="Tìm tên sản phẩm..." value="{{ request('keyword') }}" style="max-width:250px;">
        <select name="status" style="max-width:180px;">
            <option value="">-- Tất cả trạng thái --</option>
            <option value="pending" @selected(request('status')==='pending')>Chờ duyệt</option>
            <option value="active" @selected(request('status')==='active')>Đang hiển thị</option>
            <option value="sold" @selected(request('status')==='sold')>Đã bán</option>
            <option value="hidden" @selected(request('status')==='hidden')>Đã ẩn</option>
        </select>
        <button class="btn btn-primary" type="submit">Lọc</button>
    </form>

    <table>
        <thead>
            <tr><th>Tên</th><th>Người đăng</th><th>Danh mục</th><th>Trạng thái</th><th></th></tr>
        </thead>
        <tbody>
        @foreach($products as $p)
            <tr>
                <td>{{ $p->title }}</td>
                <td>{{ $p->seller->name ?? '—' }}<br><small>{{ $p->seller->email ?? '' }}</small></td>
                <td>{{ $p->category->name ?? '—' }}</td>
                <td><span class="badge badge-{{ $p->status }}">{{ $p->status }}</span></td>
                <td>
                    @if($p->status === 'pending')
                        <form action="{{ route('admin.products.approve', $p->id) }}" method="POST" style="display:inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-primary" type="submit">Duyệt</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-secondary">Sửa</a>
                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" style="display:inline"
                          onsubmit="return confirm('Xóa sản phẩm này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div style="margin-top:20px;">{{ $products->links() }}</div>
@endsection