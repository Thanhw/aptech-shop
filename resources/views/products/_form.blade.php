<div class="space-y-5">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Danh mục</label>
        <select name="category_id" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tiêu đề</label>
        <input type="text" name="title" required value="{{ old('title', $product->title ?? '') }}"
               placeholder="VD: iPhone 13 Pro Max 256GB cũ đẹp"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Mô tả</label>
        <textarea name="description" rows="4" placeholder="Mô tả tình trạng, lý do bán, phụ kiện đi kèm..."
                  class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Hình thức</label>
            <select name="listing_type" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
                <option value="fixed_price" @selected(old('listing_type', $product->listing_type ?? '') === 'fixed_price')>Giá cố định</option>
                <option value="negotiable" @selected(old('listing_type', $product->listing_type ?? '') === 'negotiable')>Có thể thương lượng</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tình trạng</label>
            <select name="condition_type" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
                <option value="new" @selected(old('condition_type', $product->condition_type ?? '') === 'new')>Mới</option>
                <option value="like_new" @selected(old('condition_type', $product->condition_type ?? '') === 'like_new')>Như mới</option>
                <option value="used_good" @selected(old('condition_type', $product->condition_type ?? '') === 'used_good')>Đã dùng - Tốt</option>
                <option value="used_fair" @selected(old('condition_type', $product->condition_type ?? '') === 'used_fair')>Đã dùng - Khá</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Giá bán (VNĐ)</label>
            <input type="number" name="price" min="0" required value="{{ old('price', $product->price ?? '') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Giá gốc (VNĐ) <span class="font-normal text-gray-400">— để trống nếu không có</span>
            </label>
            <input type="number" name="original_price" min="0" placeholder="VD: 20000000"
                   value="{{ old('original_price', $product->original_price ?? '') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
        </div>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Số lượng</label>
        <input type="number" name="quantity" min="1" required value="{{ old('quantity', $product->quantity ?? 1) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tỉnh/Thành phố</label>
            <input type="text" name="location_province" value="{{ old('location_province', $product->location_province ?? '') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Quận/Huyện</label>
            <input type="text" name="location_district" value="{{ old('location_district', $product->location_district ?? '') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Phường/Xã</label>
            <input type="text" name="location_ward" value="{{ old('location_ward', $product->location_ward ?? '') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
        </div>
    </div>

    {{-- Trạng thái - Chỉ hiển thị khi sửa sản phẩm --}}
    @if(isset($product) && $product)
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Trạng thái</label>
            <select name="status" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
                <option value="draft" @selected($product->status === 'draft')>Nháp</option>
                <option value="pending" @selected($product->status === 'pending')>Chờ duyệt</option>
                <option value="active" @selected($product->status === 'active')>Đang bán</option>
                <option value="sold" @selected($product->status === 'sold')>Đã bán</option>
                <option value="hidden" @selected($product->status === 'hidden')>Đã ẩn</option>
            </select>
        </div>
    @endif
</div>