@extends('layouts.app')
@section('title', 'Giỏ hàng')

@section('content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">🛒 Giỏ hàng</h1>

    @if($cartItems->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Giỏ hàng của bạn đang trống.
            <a href="{{ route('products.index') }}" class="text-orange-600 font-medium hover:underline">Tiếp tục mua sắm</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Phần bên trái: Danh sách sản phẩm --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-gray-100">
                    <label class="flex items-center gap-3 p-4 border-b border-gray-100 cursor-pointer">
                        <input type="checkbox" id="select-all" checked onchange="toggleAll(this)"
                               class="w-4 h-4 accent-orange-500 cursor-pointer">
                        <span class="text-sm font-medium text-gray-700">Chọn tất cả ({{ $cartItems->count() }} sản phẩm)</span>
                    </label>

                    <div class="divide-y divide-gray-100">
                        @foreach($cartItems as $item)
                            @php
                                $product = $item->product;
                                $variant = $item->variant;
                                $price = $variant ? $variant->price : ($product->price ?? 0);
                            @endphp
                            @if($product)
                                <div class="flex items-center gap-4 p-4">
                                    {{-- Checkbox chọn sản phẩm --}}
                                    <input type="checkbox" name="selected_items[]" value="{{ $item->id }}" checked
                                           class="item-checkbox w-4 h-4 accent-orange-500 cursor-pointer shrink-0"
                                           data-price="{{ $price }}"
                                           data-id="{{ $item->id }}"
                                           onchange="recalculate()">

                                    {{-- Hình ảnh --}}
                                    <div class="w-16 h-16 rounded-lg shrink-0 overflow-hidden flex items-center justify-center bg-gray-100">
                                        @if($product->images->first())
                                            <img src="{{ asset('storage/' . $product->images->first()->path) }}" 
                                                 alt="{{ $product->images->first()->alt_text ?? $product->title }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-2xl">📦</div>
                                        @endif
                                    </div>
                                    
                                    {{-- Thông tin sản phẩm --}}
                                    <div class="flex-1 min-w-0">
                                        <a href="{{ route('products.show', $product->id) }}" 
                                           class="text-sm font-semibold text-gray-800 hover:text-orange-600 line-clamp-1">
                                            {{ $product->title }}
                                        </a>
                                        @if($variant)
                                            <div class="text-xs text-gray-400 mt-0.5">Biến thể: {{ $variant->name }}</div>
                                        @endif
                                        <div class="text-red-600 font-bold text-sm mt-1">
                                            {{ number_format($price, 0, ',', '.') }}đ
                                            <span class="text-xs font-normal text-gray-400">x {{ $item->quantity }}</span>
                                        </div>
                                    </div>
                                    
                                    {{-- Nút cập nhật và xóa --}}
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-1">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $product->quantity }}"
                                                   class="w-16 border border-gray-300 rounded-lg px-2 py-1 text-sm text-center">
                                            <button type="submit" class="text-xs text-blue-600">Cập nhật</button>
                                        </form>
                                        
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-500 px-3 py-1.5 rounded-lg border border-red-100">Xóa</button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Phần bên phải: Thanh toán --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-100 p-5 sticky top-20">
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span id="selected-count">Đã chọn {{ $cartItems->count() }} sản phẩm</span>
                        <span id="subtotal-display" class="font-semibold text-gray-800">{{ number_format($totalAmount, 0, ',', '.') }}đ</span>
                    </div>
                    <p class="text-xs text-gray-400 mb-4">
                        Phí nền tảng đã bao gồm trong giá hiển thị.
                    </p>

                    {{-- Nút thanh toán - Dùng JavaScript để gửi selected items --}}
                    <button type="button" onclick="goToCheckout()"
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm py-2.5 rounded-full transition-colors">
                        Tiến hành thanh toán
                    </button>
                    <p class="text-[11px] text-gray-400 text-center mt-3">* Bạn sẽ được chuyển đến trang thanh toán.</p>
                </div>
            </div>
        </div>
    @endif

    <script>
        function toggleAll(source) {
            document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = source.checked);
            recalculate();
        }

        function recalculate() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            let total = 0, count = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    total += parseFloat(cb.dataset.price);
                    count++;
                }
            });

            document.getElementById('subtotal-display').textContent = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
            document.getElementById('selected-count').textContent = 'Đã chọn ' + count + ' sản phẩm';
            document.getElementById('select-all').checked = count === checkboxes.length;
        }
        
        function goToCheckout() {
            // Lấy tất cả checkbox đang được check
            const selectedIds = [];
            document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
                selectedIds.push(cb.dataset.id);
            });
            
            if (selectedIds.length === 0) {
                alert('Vui lòng chọn ít nhất 1 sản phẩm!');
                return;
            }
            
            // Tạo URL với selected items
            const url = new URL('{{ route('checkout.index') }}', window.location.origin);
            selectedIds.forEach(id => {
                url.searchParams.append('selected_items[]', id);
            });
            
            // Chuyển đến trang checkout
            window.location.href = url.toString();
        }
        
        document.addEventListener('DOMContentLoaded', recalculate);
    </script>
@endsection