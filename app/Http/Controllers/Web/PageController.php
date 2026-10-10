<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    /**
     * Trang hỗ trợ
     */
    public function support()
    {
        $faqs = [
            [
                'question' => 'Làm sao để đăng bán sản phẩm?',
                'answer' => 'Bạn cần đăng ký tài khoản, sau đó vào mục "Trở thành người bán" trong trang hồ sơ. Sau khi được duyệt, bạn có thể đăng tin bán sản phẩm miễn phí.'
            ],
            [
                'question' => 'Phí đăng tin là bao nhiêu?',
                'answer' => 'AptechShop miễn phí 100% cho việc đăng tin cơ bản. Bạn có thể mua gói VIP hoặc Boost để sản phẩm được ưu tiên hiển thị.'
            ],
            [
                'question' => 'Làm sao để mua hàng an toàn?',
                'answer' => 'Luôn kiểm tra kỹ sản phẩm trước khi thanh toán. Ưu tiên thanh toán qua ví AptechShop để được bảo vệ. Không chuyển khoản trước khi nhận hàng với người bán không uy tín.'
            ],
            [
                'question' => 'Tôi muốn hoàn tiền thì làm sao?',
                'answer' => 'Vào mục "Đơn mua", chọn đơn hàng cần hoàn tiền, ấn "Yêu cầu hoàn tiền" và cung cấp lý do. Admin sẽ xử lý trong vòng 24h.'
            ],
            [
                'question' => 'Làm sao để liên hệ người bán?',
                'answer' => 'Trên trang chi tiết sản phẩm, ấn nút "Chat" để nhắn tin trực tiếp với người bán. Bạn cũng có thể xem thông tin liên hệ trong trang shop.'
            ],
            [
                'question' => 'Tài khoản của tôi bị khóa, phải làm sao?',
                'answer' => 'Vui lòng liên hệ hotline 1900 xxxx hoặc email hotro@aptechshop.vn để được hỗ trợ. Chúng tôi sẽ kiểm tra và phản hồi trong vòng 24h.'
            ],
            [
                'question' => 'Làm sao để nâng cấp VIP?',
                'answer' => 'Vào mục "Nâng cấp VIP" trên thanh menu, chọn gói phù hợp và thanh toán bằng số dư ví. Gói VIP sẽ có hiệu lực ngay sau khi thanh toán.'
            ],
            [
                'question' => 'Tôi muốn báo cáo sản phẩm vi phạm?',
                'answer' => 'Trên trang chi tiết sản phẩm, ấn nút "Báo cáo" ở góc phải. Điền lý do và gửi. Admin sẽ kiểm tra và xử lý trong vòng 24h.'
            ],
        ];

        return view('pages.support', compact('faqs'));
    }

    /**
     * Trang liên hệ
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Xử lý gửi form liên hệ
     */
    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Lưu vào database hoặc gửi email
        // Ví dụ: gửi email đến admin
        // Mail::to('hotro@aptechshop.vn')->send(new ContactMail($validated));

        // Tạm thời chỉ trả về thông báo
        return back()->with('success', 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong vòng 24h.');
    }

    /**
     * Trang hướng dẫn sử dụng
     */
    public function guide()
    {
        return view('pages.guide');
    }

    /**
     * Trang chính sách & điều khoản
     */
    public function policy()
    {
        return view('pages.policy');
    }
}
