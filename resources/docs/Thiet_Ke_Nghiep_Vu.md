TÀI LIỆU ĐẶC TẢ NGHIỆP VỤ: 
HỆ THỐNG CHO THUÊ SẢN PHẨM
1. Mô hình kinh doanh cốt lõi (Business & Pricing Model)
Nền tảng hoạt động theo mô hình trung gian kết nối Người bán (Seller) và Người mua/thuê (Buyer). Doanh thu của hệ thống đến từ 3 nguồn chính:
•	Phí hoa hồng (Commission Fee): Sàn sẽ thu một phần trăm chiết khấu trên mỗi đơn hàng giao dịch thành công (Lưu tại cột commission_fee của bảng Order).
•	Gói thành viên (VIP Packages): Người dùng có thể mua các gói VIP (Lưu ở bảng Vip_package) để nhận đặc quyền, thời hạn quản lý qua start_at và expires_at. Tài khoản sẽ được cập nhật cờ is_vip trong bảng User.
•	Dịch vụ đẩy tin (Boost Product): Người bán trả phí để sản phẩm hiển thị lên đầu (Quản lý qua trường is_boosted và thời hạn boosted_until ở bảng Products).
2. Kịch bản Use Case: Đặt Thuê Sản Phẩm
Tác nhân: Người đi thuê (Buyer). Luồng xử lý chính:
1.	Khách hàng chọn sản phẩm có hỗ trợ thuê và định thời gian thuê.
2.	Hệ thống kiểm tra ngầm để đảm bảo không trùng lịch với các đơn thuê trước đó (Dựa vào start_date và end_date trong bảng Rental).
3.	Hệ thống tính toán và hiển thị:
o	Tổng tiền thuê = Số ngày x daily_rate.
o	Tiền cọc (deposit).
4.	Khách hàng thanh toán qua cổng thanh toán (Ghi nhận vào bảng Payments).
5.	Tạo bản ghi vào bảng Order với type = 'rent' và tạo chi tiết thuê vào bảng Rental.
3. Kịch bản Use Case: Mua đứt Sản Phẩm
Tác nhân: Người mua (Buyer). Luồng xử lý chính:
1.	Khách hàng đặt mua một sản phẩm có trạng thái sẵn sàng.
2.	Hệ thống xác nhận thanh toán và tạo bản ghi Order với type = 'buy'.
3.	Lưu thông tin buyer_id (Người mua) và seller_id (Người bán chủ sản phẩm).
4.	Sàn tự động trích lập phí hoa hồng (commission_fee) từ tổng giá trị đơn (total_amount).
5.	Người bán nhận thông báo và tiến hành giao hàng.
4. Kịch bản Use Case: Quản lý và Đẩy tin Sản Phẩm (Dành cho Seller)
Tác nhân: Người bán (Seller). Luồng xử lý chính:
1.	Người bán đăng tải sản phẩm mới (Tạo bản ghi Products kèm nhiều ảnh vào Product_images).
2.	Tùy chọn định giá: Đặt price (để bán đứt) hoặc rent_price_per_day (để cho thuê).
3.	Người bán có thể trả phí để dùng tính năng "Đẩy tin". Hệ thống bật cờ is_boosted = 1 và set ngày hết hạn vào boosted_until. Các sản phẩm này sẽ được ưu tiên load lên đầu trang chủ.

