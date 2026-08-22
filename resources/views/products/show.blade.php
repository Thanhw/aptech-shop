@extends('layouts.app')
@section('title', $product->title)

@section('content')
    <a href="{{ route('home') }}">&larr; Quay lại</a>
    <div class="card" style="margin-top:12px;">
        <h2>{{ $product->title }}</h2>
        <span class="badge badge-{{ $product->status }}">{{ $product->status }}</span>

        <div style="height:280px; background:#eee; border-radius:8px; margin:16px 0; display:flex; align-items:center; justify-content:center; overflow:hidden;">
            @if($product->images->first())
                <img src="{{ $product->images->first()->path }}" style="width:100%; height:100%; object-fit:cover;">
            @else
                <span style="color:#999;">Không có ảnh</span>
            @endif
        </div>

        <p><strong>Danh mục:</strong> {{ $product->category->name ?? '—' }}</p>
        <p><strong>Tình trạng:</strong> {{ $product->condition ?? '—' }}</p>
        <p><strong>Giá:</strong>
            @if($product->listing_type === 'rent')
                {{ number_format($product->rent_price_per_day) }}đ / ngày
            @else
                {{ number_format($product->price) }}đ
            @endif
        </p>
        <p><strong>Mô tả:</strong><br>{{ $product->description }}</p>
        <p style="color:#888; font-size:13px;">{{ $product->views }} lượt xem</p>

        <hr>
        <p><strong>Người bán:</strong> {{ $product->seller->name ?? '—' }} — {{ $product->seller->phone ?? 'chưa có SĐT' }}</p>

        @auth('api')
            <p style="color:#666; font-size:14px;">Liên hệ trực tiếp người bán để mua/thuê sản phẩm này.</p>
        @else
            <p><a href="{{ route('login') }}">Đăng nhập</a> để xem thông tin liên hệ và đăng sản phẩm của riêng bạn.</p>
        @endauth
    </div>
@endsection