<label>Danh mục</label>
<select name="category_id" required>
    <option value="">-- Chọn danh mục --</option>
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
    @endforeach
</select>

<label>Tiêu đề</label>
<input type="text" name="title" required value="{{ old('title', $product->title ?? '') }}">

<label>Mô tả</label>
<textarea name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>

<label>Hình thức</label>
<select name="listing_type" required>
    <option value="sale" @selected(old('listing_type', $product->listing_type ?? '') === 'sale')>Bán</option>
    <option value="rent" @selected(old('listing_type', $product->listing_type ?? '') === 'rent')>Cho thuê</option>
</select>

<label>Giá bán (VNĐ)</label>
<input type="number" name="price" value="{{ old('price', $product->price ?? '') }}">

<label>Giá thuê / ngày (VNĐ)</label>
<input type="number" name="rent_price_per_day" value="{{ old('rent_price_per_day', $product->rent_price_per_day ?? '') }}">

<label>Tình trạng</label>
<input type="text" name="condition" placeholder="Mới / Đã qua sử dụng..." value="{{ old('condition', $product->condition ?? '') }}">