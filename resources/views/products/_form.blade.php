<div class="space-y-5">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Danh mục</label>
        <select name="category_id" required
                class="w-full !border !border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>
                    {{ $cat->icon }} {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tiêu đề</label>
        <input type="text" name="title" required value="{{ old('title', $product->title ?? '') }}"
               placeholder="VD: iPhone 13 Pro Max 256GB cũ đẹp"
               class="w-full !border !border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Mô tả</label>
        <textarea name="description" rows="4" placeholder="Mô tả tình trạng, lý do bán, phụ kiện đi kèm..."
                  class="w-full !border !border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Hình thức</label>
            <select name="listing_type" id="listing_type" required
                    class="w-full !border !border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
                <option value="sale" @selected(old('listing_type', $product->listing_type ?? '') === 'sale')>Bán đứt</option>
                <option value="rent" @selected(old('listing_type', $product->listing_type ?? '') === 'rent')>Cho thuê</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tình trạng</label>
            <input type="text" name="condition" placeholder="Mới / Đã qua sử dụng..." value="{{ old('condition', $product->condition ?? '') }}"
                   class="w-full !border !border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" id="sale-fields">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Giá bán (VNĐ)</label>
            <input type="number" name="price" min="0" value="{{ old('price', $product->price ?? '') }}"
                   class="w-full !border !border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Giảm giá (%) <span class="font-normal text-gray-400">— để trống nếu không giảm</span>
            </label>
            <input type="number" name="discount_percent" min="1" max="90" placeholder="VD: 10"
                   value="{{ old('discount_percent', $product->discount_percent ?? '') }}"
                   class="w-full !border !border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
        </div>
    </div>

    <div id="rent-fields">
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Giá thuê / ngày (VNĐ)</label>
        <input type="number" name="rent_price_per_day" min="0" value="{{ old('rent_price_per_day', $product->rent_price_per_day ?? '') }}"
               class="w-full !border !border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Khu vực</label>
        <select name="city" class="w-full !border !border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-orange-400 focus:border-orange-400">
            <option value="">-- Chọn khu vực --</option>
            @foreach($provinces as $p)
                <option value="{{ $p }}" @selected(old('city', $product->city ?? '') === $p)>{{ $p }}</option>
            @endforeach
        </select>
    </div>
</div>

<script>
    // Ẩn/hiện field theo hình thức Bán / Thuê
    (function () {
        const typeSelect = document.getElementById('listing_type');
        const saleFields = document.getElementById('sale-fields');
        const rentFields = document.getElementById('rent-fields');

        function toggle() {
            const isRent = typeSelect.value === 'rent';
            saleFields.style.display = isRent ? 'none' : 'grid';
            rentFields.style.display = isRent ? 'block' : 'none';
        }
        typeSelect.addEventListener('change', toggle);
        toggle();
    })();
</script>