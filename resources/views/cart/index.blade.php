@extends('layouts.app')
@section('title', 'Giỏ hàng')

@section('content')
@php
    $totalItems = $cartItems->sum('quantity');
    $totalLines = $cartItems->count();
@endphp

<div class="max-w-6xl mx-auto space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Giỏ hàng</h1>
                <p class="text-sm text-gray-500 mt-0.5">
                    @if($totalLines > 0)
                        {{ $totalLines }} sản phẩm · {{ $totalItems }} món
                    @else
                        Giỏ hàng trống
                    @endif
                </p>
            </div>
        </div>

        @if($totalLines > 0)
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-orange-600 px-4 py-2.5 rounded-full border border-gray-200 hover:border-orange-300 hover:bg-orange-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Thêm sản phẩm
            </a>
        @endif
    </div>

    {{-- ==================== EMPTY STATE ==================== --}}
    @if($cartItems->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm py-20 text-center">
            <div class="w-24 h-24 mx-auto mb-5 rounded-full bg-orange-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-orange-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <p class="text-gray-700 font-semibold mb-1">Giỏ hàng của bạn đang trống</p>
            <p class="text-sm text-gray-400 mb-6">Khám phá hàng ngàn sản phẩm chất lượng với giá tốt</p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-6 py-3 rounded-full transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Tiếp tục mua sắm
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ==================== CỘT TRÁI: DANH SÁCH ==================== --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Select all bar --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                    <label class="flex items-center gap-3 p-4 cursor-pointer select-none">
                        <input type="checkbox" id="select-all" checked onchange="toggleAll(this)"
                               class="w-4 h-4 accent-orange-500 cursor-pointer rounded">
                        <span class="text-sm font-medium text-gray-700">
                            Chọn tất cả
                            <span class="text-gray-400 font-normal">({{ $totalLines }} sản phẩm)</span>
                        </span>
                    </label>
                </div>

                {{-- Cart items --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm divide-y divide-gray-100">
                    @foreach($cartItems as $item)
                        @php
                            $product = $item->product;
                            if (! $product) continue;

                            $variant = $item->variant;
                            $price = $variant?->price ?? $product->price;
                            $lineTotal = $price * $item->quantity;
                            $isAvailable = $product->status === 'active';
                        @endphp

                        <div class="cart-item flex flex-col sm:flex-row sm:items-center gap-4 p-4 hover:bg-gray-50/50 transition-colors"
                             data-item-id="{{ $item->id }}">

                            {{-- Checkbox --}}
                            <div class="flex items-start sm:items-center gap-3 sm:gap-4 flex-1 min-w-0">
                                <input type="checkbox"
                                       class="item-checkbox w-4 h-4 accent-orange-500 cursor-pointer rounded shrink-0 mt-1 sm:mt-0"
                                       data-id="{{ $item->id }}"
                                       data-price="{{ $price }}"
                                       data-quantity="{{ $item->quantity }}"
                                       onchange="recalculate()"
                                       {{ $isAvailable ? 'checked' : 'disabled' }}>

                                {{-- Product image --}}
                                <a href="{{ route('products.show', $product->id) }}"
                                   class="w-20 h-20 rounded-xl shrink-0 overflow-hidden bg-gray-100 relative group">
                                    @if($product->images->first())
                                        <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                             alt="{{ $product->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                    @endif

                                    @if(! $isAvailable)
                                        <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                            <span class="text-white text-[10px] font-bold uppercase">Hết hàng</span>
                                        </div>
                                    @endif
                                </a>

                                {{-- Info --}}
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="text-sm font-semibold text-gray-800 hover:text-orange-600 line-clamp-2 transition-colors">
                                        {{ $product->title }}
                                    </a>

                                    @if($variant)
                                        <div class="inline-flex items-center gap-1 text-xs text-gray-500 bg-gray-50 border border-gray-100 px-2 py-0.5 rounded mt-1">
                                            {{ $variant->name }}
                                        </div>
                                    @endif

                                    <div class="flex items-center gap-2 mt-1.5">
                                        <span class="text-red-600 font-bold text-sm">
                                            {{ number_format($price, 0, ',', '.') }}đ
                                        </span>
                                        @if($product->original_price && $product->original_price > $price)
                                            <span class="text-xs text-gray-400 line-through">
                                                {{ number_format($product->original_price, 0, ',', '.') }}đ
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex items-center gap-3 sm:gap-4 pl-7 sm:pl-0">

                                {{-- Quantity input --}}
                                <form action="{{ route('cart.update', $item->id) }}"
                                      method="POST"
                                      class="quantity-form flex items-center border border-gray-200 rounded-lg overflow-hidden bg-white">
                                    @csrf
                                    @method('PUT')

                                    <button type="button"
                                            onclick="decreaseQty(this)"
                                            class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/>
                                        </svg>
                                    </button>

                                    <input type="number"
                                           name="quantity"
                                           value="{{ $item->quantity }}"
                                           min="1"
                                           max="{{ $product->quantity }}"
                                           onchange="this.form.submit()"
                                           class="w-10 h-8 text-center text-sm font-medium border-0 focus:outline-none focus:ring-2 focus:ring-orange-200 bg-transparent [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">

                                    <button type="button"
                                            onclick="increaseQty(this)"
                                            class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </button>
                                </form>

                                {{-- Line total --}}
                                <div class="text-right shrink-0 min-w-[90px] hidden sm:block">
                                    <div class="text-sm font-bold text-gray-800 line-total">
                                        {{ number_format($lineTotal, 0, ',', '.') }}đ
                                    </div>
                                </div>

                                {{-- Delete --}}
                                <form action="{{ route('cart.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-8 h-8 rounded-full hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors shrink-0"
                                            title="Xóa">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Continue shopping --}}
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-orange-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Tiếp tục mua sắm
                </a>
            </div>

            {{-- ==================== CỘT PHẢI: THANH TOÁN ==================== --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 lg:sticky lg:top-24 space-y-4">

                    <div class="flex items-center gap-2 pb-3 border-b border-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Đơn hàng của bạn</h2>
                    </div>

                    {{-- Chọn tất cả toggle (mobile) --}}
                    <label class="flex items-center justify-between cursor-pointer py-1">
                        <span class="text-sm text-gray-600">Chọn tất cả</span>
                        <input type="checkbox" id="select-all-mobile" checked onchange="toggleAll(this)"
                               class="w-4 h-4 accent-orange-500 cursor-pointer rounded">
                    </label>

                    {{-- Summary --}}
                    <div class="space-y-2.5 pt-2 border-t border-gray-100">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Sản phẩm đã chọn</span>
                            <span id="selected-count" class="font-medium text-gray-800">0</span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Tạm tính</span>
                            <span id="subtotal-display" class="font-semibold text-gray-800">0đ</span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Phí vận chuyển</span>
                            <span class="text-xs text-gray-400 italic">Tính khi thanh toán</span>
                        </div>

                        <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                            <span class="text-sm font-semibold text-gray-700">Tổng cộng</span>
                            <span id="total-display" class="text-lg font-bold text-red-600">0đ</span>
                        </div>
                    </div>

                    {{-- Note --}}
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-xs text-blue-700">
                            Phí vận chuyển sẽ được tính ở bước tiếp theo.
                        </div>
                    </div>

                    {{-- Checkout button --}}
                    <button type="button"
                            onclick="goToCheckout()"
                            id="checkout-btn"
                            class="w-full inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm py-3.5 rounded-xl transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        Tiến hành thanh toán
                    </button>

                    <p class="text-[11px] text-gray-400 text-center">
                        Bạn sẽ được chuyển đến trang thanh toán
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- ==================== JAVASCRIPT ==================== --}}
<script>
/* ============================================
   QUANTITY +/- BUTTONS
   ============================================ */
function decreaseQty(btn) {
    const form = btn.closest('form');
    const input = form.querySelector('input[name="quantity"]');
    const current = parseInt(input.value);
    const min = parseInt(input.min) || 1;
    if (current > min) {
        input.value = current - 1;
        form.submit();
    }
}

function increaseQty(btn) {
    const form = btn.closest('form');
    const input = form.querySelector('input[name="quantity"]');
    const current = parseInt(input.value);
    const max = parseInt(input.max) || 999;
    if (current < max) {
        input.value = current + 1;
        form.submit();
    }
}

/* ============================================
   TOGGLE ALL
   ============================================ */
function toggleAll(source) {
    document.querySelectorAll('.item-checkbox:not(:disabled)').forEach(cb => {
        cb.checked = source.checked;
    });

    // Sync 2 checkbox select-all (desktop + mobile)
    document.querySelectorAll('#select-all, #select-all-mobile').forEach(cb => {
        if (cb !== source) cb.checked = source.checked;
    });

    recalculate();
}

/* ============================================
   TÍNH TỔNG TIỀN — ĐÃ FIX BUG
   ============================================ */
function recalculate() {
    const checkboxes = document.querySelectorAll('.item-checkbox:not(:disabled)');
    let total = 0;
    let count = 0;

    checkboxes.forEach(cb => {
        if (cb.checked) {
            const price = parseFloat(cb.dataset.price) || 0;
            const qty = parseInt(cb.dataset.quantity) || 1;
            total += price * qty;   // ✅ FIX: nhân với quantity
            count++;
        }
    });

    // Update displays
    const subtotalEl = document.getElementById('subtotal-display');
    const totalEl = document.getElementById('total-display');
    const countEl = document.getElementById('selected-count');

    if (subtotalEl) subtotalEl.textContent = formatVND(total);
    if (totalEl) totalEl.textContent = formatVND(total);
    if (countEl) countEl.textContent = count + ' sản phẩm';

    // Update select-all states
    const allChecked = count === checkboxes.length && checkboxes.length > 0;
    document.querySelectorAll('#select-all, #select-all-mobile').forEach(cb => {
        cb.checked = allChecked;
    });

    // Disable checkout button if none selected
    const checkoutBtn = document.getElementById('checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.disabled = count === 0;
        checkoutBtn.classList.toggle('opacity-50', count === 0);
        checkoutBtn.classList.toggle('cursor-not-allowed', count === 0);
    }
}

function formatVND(amount) {
    return new Intl.NumberFormat('vi-VN').format(amount) + 'đ';
}

/* ============================================
   CHUYỂN SANG CHECKOUT
   ============================================ */
function goToCheckout() {
    const selectedIds = [];
    document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
        selectedIds.push(cb.dataset.id);
    });

    if (selectedIds.length === 0) {
        alert('Vui lòng chọn ít nhất 1 sản phẩm để thanh toán!');
        return;
    }

    const url = new URL('{{ route('checkout.index') }}', window.location.origin);
    selectedIds.forEach(id => {
        url.searchParams.append('selected_items[]', id);
    });

    window.location.href = url.toString();
}

/* ============================================
   KHỞI TẠO
   ============================================ */
document.addEventListener('DOMContentLoaded', function () {
    recalculate();

    // Auto-submit quantity form khi input thay đổi (đã có onchange inline)
    // Nhưng khi nhập số âm / 0 → tự động điều chỉnh về 1
    document.querySelectorAll('input[name="quantity"]').forEach(input => {
        input.addEventListener('blur', function () {
            const min = parseInt(this.min) || 1;
            const max = parseInt(this.max) || 999;
            let val = parseInt(this.value) || min;

            if (val < min) val = min;
            if (val > max) val = max;

            if (val !== parseInt(this.value)) {
                this.value = val;
                this.form.submit();
            }
        });
    });
});
</script>
@endsection