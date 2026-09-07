<div class="space-y-5">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
            Ảnh sản phẩm <span class="font-normal text-gray-400">(tối đa 6 ảnh — chưa xử lý lưu ảnh, chỉ xem trước)</span>
        </label>

        <div id="drop-zone"
             class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-orange-400 hover:bg-orange-50/40 transition-colors"
             onclick="document.getElementById('image-input').click()">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" />
            </svg>
            <div class="text-sm text-gray-600">
                <span class="text-orange-600 font-semibold">Bấm để chọn ảnh</span> hoặc kéo thả vào đây
            </div>
            <div class="text-xs text-gray-400 mt-1">PNG, JPG tối đa 5MB mỗi ảnh</div>
            <input type="file" id="image-input" name="images[]" accept="image/*" multiple class="hidden">
        </div>

        <div id="image-preview" class="grid grid-cols-3 sm:grid-cols-4 gap-3 mt-3"></div>
    </div>

    <hr class="border-gray-100">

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

<script>
    // Xem trước ảnh đã chọn (chỉ hiển thị ở trình duyệt, chưa gửi lên server)
    (function () {
        const input = document.getElementById('image-input');
        const dropZone = document.getElementById('drop-zone');
        const preview = document.getElementById('image-preview');
        const MAX_FILES = 6;
        let files = [];
        function render() {
            preview.innerHTML = '';
            files.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const wrap = document.createElement('div');
                    wrap.className = 'relative aspect-square rounded-lg overflow-hidden border border-gray-200';
                    wrap.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-full object-cover">
                        <button type="button" data-index="${index}"
                                class="remove-img absolute top-1 right-1 w-6 h-6 rounded-full bg-black/60 text-white text-xs flex items-center justify-center hover:bg-black/80">
                            ✕
                        </button>
                        ${index === 0 ? '<span class="absolute bottom-1 left-1 bg-orange-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded">Ảnh bìa</span>' : ''}
                    `;
                    preview.appendChild(wrap);
                    wrap.querySelector('.remove-img').addEventListener('click', () => {
                        files.splice(index, 1);
                        render();
                    });
                };
                reader.readAsDataURL(file);
            });
        }
        function addFiles(newFiles) {
            for (const file of newFiles) {
                if (files.length >= MAX_FILES) break;
                if (file.type.startsWith('image/')) files.push(file);
            }
            render();
        }
        input.addEventListener('change', e => addFiles(e.target.files));
        dropZone.addEventListener('dragover', e => {
            e.preventDefault();
            dropZone.classList.add('border-orange-400', 'bg-orange-50/40');
        });
        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('border-orange-400', 'bg-orange-50/40');
        });
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('border-orange-400', 'bg-orange-50/40');
            addFiles(e.dataTransfer.files);
        });
    })();
</script>
