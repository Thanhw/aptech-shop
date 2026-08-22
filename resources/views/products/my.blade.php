@extends('layouts.app')
@section('title', 'Sản phẩm của tôi')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 style="margin:0;">Sản phẩm của tôi</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Đăng sản phẩm mới</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tên</th><th>Giá</th><th>Trạng thái</th><th>Lượt xem</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td><a href="{{ route('products.show', $p->id) }}">{{ $p->title }}</a></td>
                <td>{{ number_format($p->price ?? $p->rent_price_per_day) }}đ</td>
                <td><span class="badge badge-{{ $p->status }}">{{ $p->status }}</span></td>
                <td>{{ $p->views }}</td>
                <td>
                    <a href="{{ route('products.edit', $p->id) }}" class="btn btn-secondary">Sửa</a>
                    <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline"
                          onsubmit="return confirm('Xóa sản phẩm này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">Xóa</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Bạn chưa đăng sản phẩm nào.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">{{ $products->links() }}</div>
@endsection