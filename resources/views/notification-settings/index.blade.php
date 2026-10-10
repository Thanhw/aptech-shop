@extends('layouts.app')
@section('title', 'Cài đặt thông báo')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- ==================== HEADER ==================== --}}
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Cài đặt thông báo</h1>
            <p class="text-sm text-gray-500 mt-0.5">Quản lý cách bạn nhận thông báo từ AptechShop</p>
        </div>
    </div>

    {{-- ==================== TỔNG QUAN ==================== --}}
    <div class="bg-gradient-to-r from-orange-50 to-amber-50 border border-orange-200 rounded-2xl p-5 flex items-start gap-3">
        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="flex-1">
            <div class="font-semibold text-orange-900 text-sm">Bạn đang bật <span id="active-count" class="text-orange-600">{{ collect([$settings->order_updates, $settings->promotions, $settings->messages, $settings->newsletter])->filter()->count() }}</span>/4 loại thông báo</div>
            <div class="text-xs text-orange-700 mt-0.5">Tắt những loại bạn không muốn nhận. Bạn có thể bật lại bất kỳ lúc nào.</div>
        </div>
    </div>

    {{-- ==================== FORM ==================== --}}
    <form action="{{ route('notification-settings.update') }}" method="POST" id="settings-form">
        @csrf
        @method('PUT')

        {{-- ==================== NHÓM 1: QUAN TRỌNG ==================== --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-5">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Thông báo quan trọng</h2>
                </div>
                <span class="text-[10px] font-bold text-red-600 bg-red-50 border border-red-200 px-2 py-0.5 rounded-full uppercase">
                    Khuyến nghị bật
                </span>
            </div>

            <div class="divide-y divide-gray-100">

                {{-- Order updates --}}
                <label class="flex items-center gap-4 p-5 cursor-pointer hover:bg-gray-50 transition-colors group">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center shrink-0 group-hover:bg-blue-100 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-800">Cập nhật đơn hàng</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            Nhận thông báo khi đơn hàng thay đổi trạng thái: xác nhận, giao hàng, hoàn thành, hủy...
                        </div>
                    </div>
                    <div class="shrink-0">
                        <input type="checkbox"
                               name="order_updates"
                               value="1"
                               class="peer sr-only setting-toggle"
                               data-setting="order_updates"
                               {{ $settings->order_updates ? 'checked' : '' }}>
                        <div class="relative w-11 h-6 bg-gray-200 peer-checked:bg-orange-500 rounded-full transition-colors cursor-pointer">
                            <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform peer-checked:translate-x-5"></div>
                        </div>
                    </div>
                </label>

                {{-- Messages --}}
                <label class="flex items-center gap-4 p-5 cursor-pointer hover:bg-gray-50 transition-colors group">
                    <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center shrink-0 group-hover:bg-purple-100 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-800">Tin nhắn</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            Nhận thông báo khi có tin nhắn mới từ người mua hoặc người bán
                        </div>
                    </div>
                    <div class="shrink-0">
                        <input type="checkbox"
                               name="messages"
                               value="1"
                               class="peer sr-only setting-toggle"
                               data-setting="messages"
                               {{ $settings->messages ? 'checked' : '' }}>
                        <div class="relative w-11 h-6 bg-gray-200 peer-checked:bg-orange-500 rounded-full transition-colors cursor-pointer">
                            <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform peer-checked:translate-x-5"></div>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        {{-- ==================== NHÓM 2: MARKETING ==================== --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-5">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                </svg>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Khuyến mãi & Marketing</h2>
            </div>

            <div class="divide-y divide-gray-100">

                {{-- Promotions --}}
                <label class="flex items-center gap-4 p-5 cursor-pointer hover:bg-gray-50 transition-colors group">
                    <div class="w-11 h-11 rounded-xl bg-pink-50 flex items-center justify-center shrink-0 group-hover:bg-pink-100 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-800">Khuyến mãi & Giảm giá</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            Nhận thông báo về mã giảm giá, flash sale và ưu đãi đặc biệt
                        </div>
                    </div>
                    <div class="shrink-0">
                        <input type="checkbox"
                               name="promotions"
                               value="1"
                               class="peer sr-only setting-toggle"
                               data-setting="promotions"
                               {{ $settings->promotions ? 'checked' : '' }}>
                        <div class="relative w-11 h-6 bg-gray-200 peer-checked:bg-orange-500 rounded-full transition-colors cursor-pointer">
                            <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform peer-checked:translate-x-5"></div>
                        </div>
                    </div>
                </label>

                {{-- Newsletter --}}
                <label class="flex items-center gap-4 p-5 cursor-pointer hover:bg-gray-50 transition-colors group">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 group-hover:bg-amber-100 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm text-gray-800">Bản tin hàng tuần</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            Nhận bản tin tổng hợp: sản phẩm mới, mẹo mua sắm, xu hướng
                        </div>
                    </div>
                    <div class="shrink-0">
                        <input type="checkbox"
                               name="newsletter"
                               value="1"
                               class="peer sr-only setting-toggle"
                               data-setting="newsletter"
                               {{ $settings->newsletter ? 'checked' : '' }}>
                        <div class="relative w-11 h-6 bg-gray-200 peer-checked:bg-orange-500 rounded-full transition-colors cursor-pointer">
                            <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform peer-checked:translate-x-5"></div>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        {{-- ==================== BUTTONS ==================== --}}
        <div class="flex flex-col sm:flex-row items-center gap-3">
            <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm px-8 py-3 rounded-xl transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Lưu cài đặt
            </button>

            <button type="button"
                    onclick="toggleAll(true)"
                    class="w-full sm:w-auto text-sm text-gray-600 hover:text-orange-600 font-medium px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                Bật tất cả
            </button>

            <button type="button"
                    onclick="toggleAll(false)"
                    class="w-full sm:w-auto text-sm text-gray-600 hover:text-red-600 font-medium px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                Tắt tất cả
            </button>
        </div>
    </form>

    {{-- ==================== GHI CHÚ ==================== --}}
    <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5">
        <div class="flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <div class="text-sm font-semibold text-gray-700 mb-1">Về thông báo</div>
                <ul class="text-xs text-gray-500 space-y-1">
                    <li>• Thông báo quan trọng về <strong>đơn hàng</strong> và <strong>thanh toán</strong> luôn được gửi bất kể cài đặt.</li>
                    <li>• Bạn có thể thay đổi cài đặt bất kỳ lúc nào.</li>
                    <li>• Các thay đổi có hiệu lực ngay sau khi lưu.</li>
                </ul>
            </div>
        </div>
    </div>

</div>

{{-- ==================== JAVASCRIPT ==================== --}}
<script>
/* ============================================
   TOGGLE ALL
   ============================================ */
function toggleAll(value) {
    document.querySelectorAll('.setting-toggle').forEach(cb => {
        cb.checked = value;
    });
    updateCount();
}

/* ============================================
   UPDATE COUNT
   ============================================ */
function updateCount() {
    const count = document.querySelectorAll('.setting-toggle:checked').length;
    const el = document.getElementById('active-count');
    if (el) el.textContent = count;
}

document.querySelectorAll('.setting-toggle').forEach(cb => {
    cb.addEventListener('change', updateCount);
});

/* ============================================
   LOADING STATE KHI SUBMIT
   ============================================ */
document.getElementById('settings-form')?.addEventListener('submit', function () {
    const btn = this.querySelector('button[type="submit"]');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = `
            <span class="flex items-center justify-center gap-2">
                <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                Đang lưu...
            </span>
        `;
    }
});
</script>
@endsection