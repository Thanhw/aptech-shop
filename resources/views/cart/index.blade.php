@extends('layouts.app')
@section('title', 'Giỏ hàng')

@section('content')
    <h1 class="text-xl font-bold text-gray-800 mb-5">🛒 Giỏ hàng</h1>

    @if($items->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 py-16 text-center text-gray-500">
            Giỏ hàng của bạn đang trống.
            <a href="{{ route('home') }}" class="text-orange-600 font-medium hover:underline">Tiếp tục mua sắm</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100">
                <label class="flex items-center gap-3 p-4 border-b border-gray-100 cursor-pointer">
                    <input type="checkbox" id="select-all" checked onchange="toggleAll(this)"
                           class="w-4 h-4 accent-orange-500 cursor-pointer">
                    <span class="text-sm font-medium text-gray-700">Chọn tất cả ({{ $items->count() }} sản phẩm)</span>
                </label>

                <div class="divide-y divide-gray-100">
                    @foreach($items as $item)
                        @php($product = $item->product)
                        @if($product)
                            <div class="flex items-center gap-4 p-4">
                                <input type="checkbox" checked
                                       class="item-checkbox w-4 h-4 accent-orange-500 cursor-pointer shrink-0"
                                       data-price="{{ $product->final_price ?? $product->price }}"
                                       onchange="recalculate()">

                                <div class="w-16 h-16 rounded-lg shrink-0 overflow-hidden flex items-center justify-center">
                                    @if($product->images->first())
                                        <img src="{{ $product->images->first()->path }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br {{ $product->placeholder_gradient }} flex items-center justify-center text-2xl">
                                            {{ $product->category->icon ?? '📦' }}
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('products.show', $product->id) }}" class="text-sm font-semibold text-gray-800 hover:text-orange-600 line-clamp-1">
                                        {{ $product->title }}
                                    </a>
                                    <div class="text-red-600 font-bold text-sm mt-1">{{ number_format($product->final_price ?? $product->price) }}đ</div>
                                </div>
                                <form action="{{ route('cart.destroy', $product->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg border border-red-100 hover:border-red-300">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-100 p-5 sticky top-20">
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span id="selected-count">Đã chọn {{ $items->count() }} sản phẩm</span>
                        <span id="subtotal-display" class="font-semibold text-gray-800">{{ number_format($subtotal) }}đ</span>
                    </div>
                    <p class="text-xs text-gray-400 mb-4">
                        Phí nền tảng đã bao gồm trong giá hiển thị. Hiện thanh toán áp dụng cho toàn bộ giỏ hàng.
                    </p>

                    <form action="{{ route('checkout') }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Phương thức thanh toán</label>
                            <select name="method" class="w-full !border !border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                                <option value="bank_transfer">Chuyển khoản (giả lập)</option>
                            </select>
                        </div>
                        <button type="submit"
                                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm py-2.5 rounded-full transition-colors">
                            Xác nhận thanh toán
                        </button>
                        <p class="text-[11px] text-gray-400 text-center">* Đây là thanh toán giả lập cho mục đích học tập.</p>
                    </form>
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

            const allChecked = count === checkboxes.length;
            document.getElementById('select-all').checked = allChecked;
        }
    </script>
@endsection