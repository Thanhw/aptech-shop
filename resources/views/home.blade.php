@extends('layouts.app')
@section('title', 'Trang chủ - Aptech Shop')

@section('content')
    <form method="GET" action="{{ route('home') }}" style="display:flex; gap:8px; margin-bottom:20px;">
        <input type="text" name="keyword" placeholder="Tìm sản phẩm..." value="{{ request('keyword') }}" style="margin:0; flex:1;">
        <select name="category_id" style="margin:0; width:200px;">
            <option value="">-- Tất cả danh mục --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary" type="submit">Tìm</button>
    </form>

    <div class="grid">
        @forelse($products as $product)
            <a href="{{ route('products.show', $product->id) }}" style="text-decoration:none; color:inherit;">
                <div class="card">
                    <div style="height:140px; background:#eee; border-radius:6px; margin-bottom:10px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        @if($product->images->first())
                            <img src="{{ $product->images->first()->path }}" style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <span style="color:#999;">Không có ảnh</span>
                        @endif
                    </div>
                    <div style="font-weight:600; margin-bottom:4px;">{{ $product->title }}</div>
                    <div style="color:#2563eb; font-weight:700;">
                        @if($product->listing_type === 'rent')
                            {{ number_format($product->rent_price_per_day) }}đ/ngày
                        @else
                            {{ number_format($product->price) }}đ
                        @endif
                    </div>
                    <div style="font-size:12px; color:#888; margin-top:4px;">{{ $product->category->name ?? '' }}</div>
                </div>
            </a>
        @empty
            <p>Chưa có sản phẩm nào.</p>
        @endforelse
    </div>

    <div style="margin-top:20px;">
        {{ $products->links() }}
    </div>
@endsection