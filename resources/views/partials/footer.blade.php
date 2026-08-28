<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 py-12 flex flex-col lg:flex-row lg:justify-between gap-10">

        {{-- Phần 1: Thương hiệu --}}
        <div class="lg:w-72 lg:shrink-0">
            <div class="flex items-center gap-1.5 mb-3">
                <span class="text-2xl">🛒</span>
                <span class="text-white font-extrabold text-lg">Aptech<span class="text-orange-500">Shop</span></span>
            </div>
            <p class="text-gray-400 text-sm leading-relaxed mb-4">
                Sàn mua bán đồ cũ uy tín, nhanh chóng và tiện lợi. Kết nối người mua – người bán trên khắp cả nước, giao dịch an toàn, giá tốt mỗi ngày.
            </p>
            <div class="flex items-center gap-3">
                <a href="#" class="w-9 h-9 rounded-full bg-blue-600 hover:opacity-80 flex items-center justify-center text-white shrink-0" aria-label="Facebook">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5 3.66 9.13 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.91h-2.34V22c4.78-.81 8.44-4.94 8.44-9.94z"/></svg>
                </a>
                <a href="#" class="w-9 h-9 rounded-full bg-sky-500 hover:opacity-80 flex items-center justify-center text-white shrink-0" aria-label="Zalo">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.02 2 11c0 2.8 1.44 5.3 3.7 6.94-.12.9-.46 2.05-1.2 3.06 0 0 1.9-.2 3.65-1.44.8.24 1.66.38 2.55.42.1.01.2.02.3.02 5.52 0 10-4.02 10-9s-4.48-9-10-9z"/></svg>
                </a>
                <a href="#" class="w-9 h-9 rounded-full bg-red-600 hover:opacity-80 flex items-center justify-center text-white shrink-0" aria-label="Youtube">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M21.8 8.001s-.2-1.4-.8-2.02c-.77-.8-1.63-.8-2.03-.85C16.11 5 12 5 12 5h-.02s-4.11 0-6.97.13c-.4.05-1.26.05-2.03.85-.6.62-.8 2.02-.8 2.02S2 9.64 2 11.28v1.44c0 1.64.2 3.28.2 3.28s.2 1.4.8 2.02c.77.8 1.78.77 2.23.86C6.8 19 12 19 12 19s4.11-.01 6.97-.14c.4-.05 1.26-.05 2.03-.85.6-.62.8-2.02.8-2.02s.2-1.64.2-3.28v-1.44c0-1.64-.2-3.27-.2-3.27zM9.98 14.6V8.93l5.4 2.84-5.4 2.83z"/></svg>
                </a>
            </div>
        </div>

        {{-- Phần 2, 3, 4: 3 cột link, chia đều bằng flex (KHÔNG dùng class "grid" để tránh đè CSS cũ) --}}
        <div class="flex flex-col sm:flex-row gap-8 sm:gap-10 text-sm flex-1 lg:justify-end">
            <div class="sm:w-40 shrink-0">
                <div class="text-white font-semibold mb-3">Về chúng tôi</div>
                <ul class="space-y-2.5 text-gray-400">
                    <li><a href="#" class="hover:text-orange-500">Giới thiệu</a></li>
                    <li><a href="#" class="hover:text-orange-500">Tuyển dụng</a></li>
                    <li><a href="#" class="hover:text-orange-500">Điều khoản sử dụng</a></li>
                    <li><a href="#" class="hover:text-orange-500">Quy chế hoạt động</a></li>
                </ul>
            </div>

            <div class="sm:w-40 shrink-0">
                <div class="text-white font-semibold mb-3">Hỗ trợ</div>
                <ul class="space-y-2.5 text-gray-400">
                    <li><a href="#" class="hover:text-orange-500">Trung tâm trợ giúp</a></li>
                    <li><a href="#" class="hover:text-orange-500">An toàn mua bán</a></li>
                    <li><a href="#" class="hover:text-orange-500">Chính sách bảo mật</a></li>
                    <li><a href="#" class="hover:text-orange-500">Giải quyết khiếu nại</a></li>
                </ul>
            </div>

            <div class="sm:w-52 shrink-0">
                <div class="text-white font-semibold mb-3">Liên hệ</div>
                <ul class="space-y-2.5 text-gray-400">
                    <li>Email: hotro@aptechshop.vn</li>
                    <li>Hotline: 1900 xxxx</li>
                    <li>Địa chỉ: PTIT, Hà Nội</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-gray-800 py-4">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
            <span>© {{ date('Y') }} AptechShop</span>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-orange-500">Điều khoản</a>
                <a href="#" class="hover:text-orange-500">Bảo mật</a>
            </div>
        </div>
    </div>
</footer>