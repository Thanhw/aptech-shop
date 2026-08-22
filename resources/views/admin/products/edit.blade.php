@extends('layouts.admin')
@section('title', 'Sửa sản phẩm (Admin)')

@section('admin-content')
    <div class="card" style="max-width:600px;">
        <h2>Sửa sản phẩm — của {{ $product->seller->name ?? 'người dùng' }}</h2>
        <form method="POST" action="{{ route('admin.products.update', $product->id) }}">
            @csrf
            @method('PUT')

            <label>Danh mục</label>
            <select name="category_id" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <label>Tiêu đề</label>
            <input type="text" name="title" required value="{{ old('title', $product->title) }}">

            <label>Mô tả</label>
            <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>

            <label>Hình thức</label>
            <select name="listing_type" required>
                <option value="sale" @selected(old('listing_type', $product->listing_type) === 'sale')>Bán</option>
                <option value="rent" @selected(old('listing_type', $product->listing_type) === 'rent')>Cho thuê</option>
            </select>

            <label>Giá bán (VNĐ)</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}">

            <label>Giá thuê / ngày (VNĐ)</label>
            <input type="number" name="rent_price_per_day" value="{{ old('rent_price_per_day', $product->rent_price_per_day) }}">

            <label>Tình trạng</label>
            <input type="text" name="condition" value="{{ old('condition', $product->condition) }}">

            <label>Trạng thái</label>
            <select name="status" required>
                <option value="pending" @selected(old('status', $product->status)==='pending')>Chờ duyệt</option>
                <option value="active" @selected(old('status', $product->status)==='active')>Đang hiển thị</option>
                <option value="sold" @selected(old('status', $product->status)==='sold')>Đã bán</option>
                <option value="hidden" @selected(old('status', $product->status)==='hidden')>Đã ẩn</option>
            </select>

            <button class="btn btn-primary" type="submit">Lưu thay đổi</button>
        </form>
    </div>
@endsection