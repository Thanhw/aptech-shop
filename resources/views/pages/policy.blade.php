@extends('layouts.app')
@section('title', 'Chính sách & Điều khoản - AptechShop')

@section('content')
<div class="bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('support') }}" class="hover:text-orange-600">Hỗ trợ</a>
            <span>/</span>
            <span class="text-gray-800">Chính sách & Điều khoản</span>
        </nav>

        {{-- Hero --}}
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-8 mb-8 text-center">
            <h1 class="text-3xl font-bold text-white mb-3">📋 Chính sách & Điều khoản</h1>
            <p class="text-white/90 max-w-2xl mx-auto">
                Vui lòng đọc kỹ các chính sách và điều khoản dưới đây trước khi sử dụng dịch vụ của AptechShop.
            </p>
            <div class="mt-4 text-white/80 text-sm">
                Cập nhật lần cuối: {{ date('d/m/Y') }}
            </div>
        </div>

        {{-- TOC --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
            <h2 class="font-bold text-gray-800 mb-3">📑 Mục lục</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                <a href="#terms" class="toc-link px-3 py-2 rounded-lg text-orange-600 hover:bg-orange-50 hover:underline transition-colors">1. Điều khoản sử dụng</a>
                <a href="#privacy" class="toc-link px-3 py-2 rounded-lg text-orange-600 hover:bg-orange-50 hover:underline transition-colors">2. Chính sách bảo mật</a>
                <a href="#transaction" class="toc-link px-3 py-2 rounded-lg text-orange-600 hover:bg-orange-50 hover:underline transition-colors">3. Chính sách giao dịch</a>
                <a href="#refund" class="toc-link px-3 py-2 rounded-lg text-orange-600 hover:bg-orange-50 hover:underline transition-colors">4. Chính sách hoàn tiền</a>
                <a href="#prohibited" class="toc-link px-3 py-2 rounded-lg text-orange-600 hover:bg-orange-50 hover:underline transition-colors">5. Hàng hóa cấm giao dịch</a>
                <a href="#dispute" class="toc-link px-3 py-2 rounded-lg text-orange-600 hover:bg-orange-50 hover:underline transition-colors">6. Giải quyết tranh chấp</a>
                <a href="#penalty" class="toc-link px-3 py-2 rounded-lg text-orange-600 hover:bg-orange-50 hover:underline transition-colors">7. Xử lý vi phạm</a>
                <a href="#contact-policy" class="toc-link px-3 py-2 rounded-lg text-orange-600 hover:bg-orange-50 hover:underline transition-colors">8. Liên hệ</a>
            </div>
        </div>

        {{-- Content --}}
        <div class="space-y-6">

            {{-- 1. Điều khoản sử dụng --}}
            <section id="terms" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">1. Điều khoản sử dụng</h2>
                <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p><strong class="text-gray-800">1.1.</strong> Khi đăng ký tài khoản và sử dụng AptechShop, bạn đồng ý tuân thủ tất cả các điều khoản được quy định tại đây.</p>
                    <p><strong class="text-gray-800">1.2.</strong> Người dùng phải từ 18 tuổi trở lên hoặc có sự đồng ý của phụ huynh/người giám hộ hợp pháp.</p>
                    <p><strong class="text-gray-800">1.3.</strong> Mỗi người chỉ được đăng ký 1 tài khoản. Nghiêm cấm tạo nhiều tài khoản để trục lợi.</p>
                    <p><strong class="text-gray-800">1.4.</strong> Người dùng có trách nhiệm bảo mật thông tin tài khoản. Mọi giao dịch phát sinh từ tài khoản của bạn đều thuộc trách nhiệm của bạn.</p>
                    <p><strong class="text-gray-800">1.5.</strong> AptechShop có quyền thay đổi, bổ sung điều khoản bất kỳ lúc nào. Người dùng có trách nhiệm theo dõi và cập nhật.</p>
                </div>
            </section>

            {{-- 2. Chính sách bảo mật --}}
            <section id="privacy" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">2. Chính sách bảo mật</h2>
                <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p><strong class="text-gray-800">2.1. Thu thập thông tin:</strong> Chúng tôi thu thập các thông tin bạn cung cấp khi đăng ký: tên, email, số điện thoại, địa chỉ.</p>
                    <p><strong class="text-gray-800">2.2. Mục đích sử dụng:</strong> Thông tin được dùng để xác thực tài khoản, hỗ trợ giao dịch và cải thiện dịch vụ.</p>
                    <p><strong class="text-gray-800">2.3. Bảo mật:</strong> Chúng tôi áp dụng các biện pháp bảo mật tiên tiến để bảo vệ dữ liệu người dùng. Mật khẩu được mã hóa một chiều.</p>
                    <p><strong class="text-gray-800">2.4. Chia sẻ thông tin:</strong> Chúng tôi KHÔNG bán, cho thuê hoặc chia sẻ thông tin cá nhân cho bên thứ ba vì mục đích thương mại.</p>
                    <p><strong class="text-gray-800">2.5. Quyền của người dùng:</strong> Bạn có quyền truy cập, chỉnh sửa hoặc yêu cầu xóa dữ liệu cá nhân của mình.</p>
                </div>
            </section>

            {{-- 3. Chính sách giao dịch --}}
            <section id="transaction" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">3. Chính sách giao dịch</h2>
                <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p><strong class="text-gray-800">3.1.</strong> AptechShop là nền tảng trung gian kết nối người mua và người bán. Chúng tôi không trực tiếp bán hàng.</p>
                    <p><strong class="text-gray-800">3.2.</strong> Người bán có trách nhiệm đảm bảo thông tin sản phẩm chính xác, hình ảnh thật và tình trạng đúng mô tả.</p>
                    <p><strong class="text-gray-800">3.3.</strong> Người mua có trách nhiệm kiểm tra kỹ sản phẩm trước khi thanh toán và xác nhận nhận hàng.</p>
                    <p><strong class="text-gray-800">3.4.</strong> Mọi giao dịch nên được thực hiện qua Ví AptechShop để được bảo vệ.</p>
                    <p><strong class="text-gray-800">3.5.</strong> AptechShop không chịu trách nhiệm cho các giao dịch thực hiện ngoài nền tảng.</p>
                </div>
            </section>

            {{-- 4. Chính sách hoàn tiền --}}
            <section id="refund" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">4. Chính sách hoàn tiền</h2>
                <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p><strong class="text-gray-800">4.1. Điều kiện hoàn tiền:</strong></p>
                    <ul class="list-disc list-inside ml-4 space-y-1">
                        <li>Hàng không đúng mô tả</li>
                        <li>Hàng bị hư hỏng trong quá trình vận chuyển</li>
                        <li>Người bán không giao hàng sau thời gian quy định</li>
                        <li>Hàng giả, hàng nhái (có bằng chứng)</li>
                    </ul>
                    <p class="mt-3"><strong class="text-gray-800">4.2. Thời hạn yêu cầu:</strong> Trong vòng 7 ngày kể từ ngày nhận hàng.</p>
                    <p><strong class="text-gray-800">4.3. Quy trình:</strong> Vào đơn hàng → "Yêu cầu hoàn tiền" → Cung cấp bằng chứng → Chờ admin xử lý (24-48h).</p>
                    <p><strong class="text-gray-800">4.4. Hình thức hoàn:</strong> Tiền được hoàn vào Ví AptechShop.</p>
                </div>
            </section>

            {{-- 5. Hàng hóa cấm --}}
            <section id="prohibited" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">5. Hàng hóa cấm giao dịch</h2>
                <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p>Nghiêm cấm đăng bán các loại hàng hóa sau:</p>
                    <ul class="list-disc list-inside ml-4 space-y-1">
                        <li>❌ Vũ khí, đạn dược, chất nổ</li>
                        <li>❌ Ma túy, chất kích thích bất hợp pháp</li>
                        <li>❌ Động vật hoang dã, sản phẩm từ động vật quý hiếm</li>
                        <li>❌ Hàng giả, hàng nhái, hàng vi phạm bản quyền</li>
                        <li>❌ Tài liệu, ấn phẩm đồi trụy</li>
                        <li>❌ Thực phẩm chức năng không rõ nguồn gốc</li>
                        <li>❌ Thuốc lá, rượu (theo quy định pháp luật)</li>
                        <li>❌ Các sản phẩm vi phạm pháp luật Việt Nam</li>
                    </ul>
                    <p class="mt-3 text-red-600 font-medium">⚠️ Vi phạm sẽ bị khóa tài khoản vĩnh viễn và báo cơ quan chức năng.</p>
                </div>
            </section>

            {{-- 6. Giải quyết tranh chấp --}}
            <section id="dispute" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">6. Giải quyết tranh chấp</h2>
                <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p><strong class="text-gray-800">6.1.</strong> Khi có tranh chấp, người mua có thể tạo yêu cầu tranh chấp trên hệ thống.</p>
                    <p><strong class="text-gray-800">6.2.</strong> AptechShop sẽ đóng vai trò trung gian, xem xét bằng chứng từ cả 2 bên.</p>
                    <p><strong class="text-gray-800">6.3.</strong> Thời gian xử lý: 3-7 ngày làm việc.</p>
                    <p><strong class="text-gray-800">6.4.</strong> Quyết định của AptechShop là quyết định cuối cùng.</p>
                    <p><strong class="text-gray-800">6.5.</strong> Nếu không đạt được thỏa thuận, các bên có thể khởi kiện theo quy định pháp luật.</p>
                </div>
            </section>

            {{-- 7. Xử lý vi phạm --}}
            <section id="penalty" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">7. Xử lý vi phạm</h2>
                <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p>Tùy theo mức độ vi phạm, người dùng có thể bị:</p>
                    <ul class="list-disc list-inside ml-4 space-y-1">
                        <li>⚠️ Cảnh cáo và yêu cầu chỉnh sửa</li>
                        <li>⚠️ Tạm khóa tài khoản (1-30 ngày)</li>
                        <li>⚠️ Khóa tài khoản vĩnh viễn</li>
                        <li>⚠️ Không hoàn lại số dư ví (đối với vi phạm nghiêm trọng)</li>
                        <li>⚠️ Chuyển hồ sơ cho cơ quan chức năng</li>
                    </ul>
                </div>
            </section>

            {{-- 8. Liên hệ --}}
            <section id="contact-policy" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100">8. Liên hệ</h2>
                <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                    <p>Nếu có bất kỳ thắc mắc nào về chính sách và điều khoản, vui lòng liên hệ:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="font-semibold text-gray-800 mb-1">📧 Email</div>
                            <a href="mailto:hotro@aptechshop.vn" class="text-orange-600 hover:underline">hotro@aptechshop.vn</a>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="font-semibold text-gray-800 mb-1">📞 Hotline</div>
                            <a href="tel:1900123456" class="text-orange-600 hover:underline">1900 xxxx</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        {{-- CTA --}}
        <div class="bg-gradient-to-r from-amber-400 to-orange-500 rounded-2xl p-8 mt-8 text-center">
            <h2 class="text-2xl font-bold text-white mb-3">Bạn đã hiểu rõ chính sách?</h2>
            <p class="text-white/90 mb-5">Bắt đầu mua bán ngay trên AptechShop</p>
            <a href="{{ route('home') }}"
                class="inline-block bg-white text-orange-600 font-bold px-8 py-3 rounded-full hover:bg-gray-100 transition-colors">
                🚀 Bắt đầu ngay
            </a>
        </div>
    </div>
</div>
@endsection