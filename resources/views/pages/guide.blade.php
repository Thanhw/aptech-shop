@extends('layouts.app')
@section('title', 'Hướng dẫn sử dụng - AptechShop')

@section('content')
<div class="bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('support') }}" class="hover:text-orange-600">Hỗ trợ</a>
            <span>/</span>
            <span class="text-gray-800">Hướng dẫn sử dụng</span>
        </nav>

        {{-- Hero --}}
        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl p-8 mb-8 text-center">
            <h1 class="text-3xl font-bold text-white mb-3">📖 Hướng dẫn sử dụng</h1>
            <p class="text-white/90 max-w-2xl mx-auto">
                Tất cả những gì bạn cần biết để sử dụng AptechShop hiệu quả - từ đăng ký tài khoản, mua hàng đến bán hàng.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

            {{-- Sidebar - Mục lục --}}
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sticky top-32">
                    <h2 class="text-sm font-bold text-gray-800 mb-4 uppercase tracking-wide">📑 Mục lục</h2>
                    <nav class="space-y-1 text-sm max-h-[60vh] overflow-y-auto custom-scrollbar pr-1">
                        <a href="#register" class="toc-link block px-3 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors">
                            1. Đăng ký tài khoản
                        </a>
                        <a href="#buy" class="toc-link block px-3 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors">
                            2. Hướng dẫn mua hàng
                        </a>
                        <a href="#sell" class="toc-link block px-3 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors">
                            3. Hướng dẫn bán hàng
                        </a>
                        <a href="#payment" class="toc-link block px-3 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors">
                            4. Thanh toán & Ví
                        </a>
                        <a href="#order" class="toc-link block px-3 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors">
                            5. Quản lý đơn hàng
                        </a>
                        <a href="#vip" class="toc-link block px-3 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors">
                            6. Nâng cấp VIP
                        </a>
                        <a href="#safety" class="toc-link block px-3 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors">
                            7. Giao dịch an toàn
                        </a>
                    </nav>
                </div>
            </aside>

            {{-- Main Content --}}
            <div class="lg:col-span-3 space-y-6">

                {{-- 1. Đăng ký tài khoản --}}
                <section id="register" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">1</span>
                        <h2 class="text-xl font-bold text-gray-800">Đăng ký tài khoản</h2>
                    </div>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p><strong class="text-gray-800">Bước 1:</strong> Truy cập <a href="{{ route('home') }}" class="text-orange-600 hover:underline">AptechShop</a> và ấn nút <strong>"Đăng ký"</strong> ở góc phải trên cùng.</p>
                        <p><strong class="text-gray-800">Bước 2:</strong> Điền đầy đủ thông tin: Tên đăng nhập, Email, Số điện thoại và Mật khẩu (tối thiểu 8 ký tự).</p>
                        <p><strong class="text-gray-800">Bước 3:</strong> Ấn <strong>"Đăng ký"</strong> để hoàn tất. Bạn sẽ được tự động đăng nhập vào hệ thống.</p>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-4">
                            <p class="text-blue-800"><strong>💡 Mẹo:</strong> Nên sử dụng email thật để có thể khôi phục mật khẩu khi cần thiết.</p>
                        </div>
                    </div>
                </section>

                {{-- 2. Hướng dẫn mua hàng --}}
                <section id="buy" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">2</span>
                        <h2 class="text-xl font-bold text-gray-800">Hướng dẫn mua hàng</h2>
                    </div>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p><strong class="text-gray-800">Bước 1:</strong> Tìm kiếm sản phẩm bạn muốn mua bằng thanh tìm kiếm hoặc duyệt qua các danh mục.</p>
                        <p><strong class="text-gray-800">Bước 2:</strong> Ấn vào sản phẩm để xem chi tiết, đọc kỹ mô tả và đánh giá từ người mua trước.</p>
                        <p><strong class="text-gray-800">Bước 3:</strong> Chọn <strong>"Thêm vào giỏ"</strong> hoặc <strong>"Mua ngay"</strong>.</p>
                        <p><strong class="text-gray-800">Bước 4:</strong> Vào giỏ hàng, chọn sản phẩm cần mua và ấn <strong>"Tiến hành thanh toán"</strong>.</p>
                        <p><strong class="text-gray-800">Bước 5:</strong> Điền địa chỉ nhận hàng, chọn phương thức thanh toán và xác nhận đơn hàng.</p>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mt-4">
                            <p class="text-green-800"><strong>✅ Lưu ý:</strong> Bạn có thể chat với người bán để hỏi thêm thông tin trước khi mua.</p>
                        </div>
                    </div>
                </section>

                {{-- 3. Hướng dẫn bán hàng --}}
                <section id="sell" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">3</span>
                        <h2 class="text-xl font-bold text-gray-800">Hướng dẫn bán hàng</h2>
                    </div>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p><strong class="text-gray-800">Bước 1:</strong> Đăng nhập và vào <strong>Hồ sơ của tôi</strong> → Ấn <strong>"Trở thành người bán"</strong>.</p>
                        <p><strong class="text-gray-800">Bước 2:</strong> Chờ admin duyệt yêu cầu (trong vòng 24h).</p>
                        <p><strong class="text-gray-800">Bước 3:</strong> Sau khi được duyệt, vào <strong>Kênh người bán</strong> → <strong>"Đăng sản phẩm mới"</strong>.</p>
                        <p><strong class="text-gray-800">Bước 4:</strong> Điền thông tin sản phẩm: Tiêu đề, mô tả, giá, tình trạng, hình ảnh và địa điểm.</p>
                        <p><strong class="text-gray-800">Bước 5:</strong> Ấn <strong>"Đăng sản phẩm"</strong> và chờ admin duyệt.</p>
                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mt-4">
                            <p class="text-amber-800"><strong>💰 Phí đăng tin:</strong> Miễn phí 100% cho tin cơ bản. Mua gói VIP hoặc Boost để được ưu tiên hiển thị.</p>
                        </div>
                    </div>
                </section>

                {{-- 4. Thanh toán & Ví --}}
                <section id="payment" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">4</span>
                        <h2 class="text-xl font-bold text-gray-800">Thanh toán & Ví</h2>
                    </div>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p><strong class="text-gray-800">Ví AptechShop:</strong> Là ví điện tử nội bộ, dùng để thanh toán và nhận tiền.</p>
                        <p><strong class="text-gray-800">Nạp tiền:</strong> Vào <strong>Ví của tôi</strong> → Ấn <strong>"Nạp tiền"</strong> → Nhập số tiền → Xác nhận.</p>
                        <p><strong class="text-gray-800">Rút tiền:</strong> Vào <strong>Ví của tôi</strong> → Ấn <strong>"Rút tiền"</strong> → Chọn tài khoản ngân hàng → Xác nhận.</p>
                        <p><strong class="text-gray-800">Phương thức thanh toán:</strong> COD (tiền mặt), Ví AptechShop, Chuyển khoản ngân hàng.</p>
                    </div>
                </section>

                {{-- 5. Quản lý đơn hàng --}}
                <section id="order" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">5</span>
                        <h2 class="text-xl font-bold text-gray-800">Quản lý đơn hàng</h2>
                    </div>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p><strong class="text-gray-800">Xem đơn hàng:</strong> Vào <strong>Đơn mua</strong> để xem tất cả đơn hàng của bạn.</p>
                        <p><strong class="text-gray-800">Theo dõi trạng thái:</strong> Mỗi đơn hàng có trạng thái: Chờ xác nhận → Đã xác nhận → Đang giao → Hoàn thành.</p>
                        <p><strong class="text-gray-800">Hủy đơn:</strong> Chỉ có thể hủy khi đơn hàng ở trạng thái <strong>"Chờ xác nhận"</strong>.</p>
                        <p><strong class="text-gray-800">Yêu cầu hoàn tiền:</strong> Vào đơn hàng → Ấn <strong>"Yêu cầu hoàn tiền"</strong> → Điền lý do.</p>
                    </div>
                </section>

                {{-- 6. Nâng cấp VIP --}}
                <section id="vip" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">6</span>
                        <h2 class="text-xl font-bold text-gray-800">Nâng cấp VIP</h2>
                    </div>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p><strong class="text-gray-800">Lợi ích VIP:</strong> Ưu tiên hiển thị, badge VIP, giảm phí hoa hồng, hỗ trợ 24/7.</p>
                        <p><strong class="text-gray-800">Cách mua:</strong> Vào <strong>Nâng cấp VIP</strong> → Chọn gói (30/90/365 ngày) → Thanh toán bằng ví.</p>
                        <p><strong class="text-gray-800">Hiệu lực:</strong> VIP sẽ có hiệu lực ngay sau khi thanh toán thành công.</p>
                    </div>
                </section>

                {{-- 7. Giao dịch an toàn --}}
                <section id="safety" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">7</span>
                        <h2 class="text-xl font-bold text-gray-800">Giao dịch an toàn</h2>
                    </div>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p>✅ <strong>Luôn kiểm tra sản phẩm</strong> trước khi thanh toán.</p>
                        <p>✅ <strong>Ưu tiên thanh toán qua ví</strong> AptechShop để được bảo vệ.</p>
                        <p>✅ <strong>Không chuyển khoản trước</strong> với người bán không uy tín.</p>
                        <p>✅ <strong>Kiểm tra đánh giá</strong> của người bán trước khi giao dịch.</p>
                        <p>✅ <strong>Báo cáo ngay</strong> nếu gặp dấu hiệu lừa đảo.</p>
                    </div>
                </section>

            </div>
        </div>

        {{-- CTA --}}
        <div class="bg-gradient-to-r from-amber-400 to-orange-500 rounded-2xl p-8 mt-8 text-center">
            <h2 class="text-2xl font-bold text-white mb-3">Cần hỗ trợ thêm?</h2>
            <p class="text-white/90 mb-5">Liên hệ với chúng tôi để được giải đáp mọi thắc mắc</p>
            <a href="{{ route('contact') }}"
                class="inline-block bg-white text-orange-600 font-bold px-8 py-3 rounded-full hover:bg-gray-100 transition-colors">
                ✉️ Liên hệ ngay
            </a>
        </div>
    </div>
</div>
@endsection