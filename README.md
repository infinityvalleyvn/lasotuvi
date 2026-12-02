# Lá Số Tử Vi Tân Biên (PHP 8.2 + MySQL)

Ứng dụng web lập, quản lý danh bạ và nghiên cứu **Lá Số Tử Vi** chuẩn theo sách *Tử Vi Đẩu Số Tân Biên* (Vân Đằng Thái Thứ Lang), xây dựng bằng **PHP thuần độc lập + MySQL** theo cấu trúc chuẩn của **LocalWP**.

## Tính năng chính
- **An sao chuẩn *Tử Vi Đẩu Số Tân Biên***:
  - Quy đổi Dương lịch ↔ Âm lịch Việt Nam (UTC+7), hỗ trợ nhập cả Dương lịch và Âm lịch.
  - Xử lý tự động **Giờ Dạ Tý (23:00–23:59)** (tính sang Giờ Tý ngày hôm sau) và **Tháng Nhuận Âm lịch** (1–15 giữ tháng chính, 16 trở đi sang tháng kế).
  - Đầy đủ 14 Chính tinh, hơn 95 Phụ tinh (Vòng Thái Tuế, Lộc Tồn/Bác Sĩ, Tràng Sinh, Lục Cát, Lục Sát, Tứ Hóa, Tuần/Triệt, độ sáng M/V/Đ/H, Cân xương tính số, Mệnh/Thân chủ, Nạp âm).
- **Xem hạn Năm – Tháng – Ngày trực tiếp trên Thiên Bàn**:
  - Đổi nhanh Năm xem hạn, Tháng Âm lịch, Ngày Âm lịch ngay trên lá số; tự động tính lại Đại vận, Tiểu hạn, 12 Nguyệt hạn, Nhật hạn, 9 Sao Lưu và 4 Lưu Tứ Hóa.
  - Bấm vào cung để tô màu nổi bật Tam phương Tứ chính & Nhị hợp theo màu Ngũ hành Bản mệnh của đương số.
- **Quản lý danh bạ & Nghiệm lý**:
  - Phân nhóm thư mục, gắn Tag nghiên cứu, lọc theo Chính tinh thủ Mệnh, liên kết người thân hai chiều.
  - Sổ ghi chú tách biệt *Lời luận giải gửi khách* và *Ghi chú nghiệm lý mật của Admin*.
  - Chia sẻ link chỉ đọc (`/share/{token}`), xuất ảnh **PNG độ phân giải cao** và **In A4**.
- **Trợ lý AI Google Gemini**: Hỗ trợ phân tích lá số và soạn nháp lời giải (cấu hình API Key trong **Cài đặt**).

## Cài đặt nhanh
1. **LocalWP**: Đặt mã nguồn theo cấu trúc `app/public/` (web root) và `app/sql/local.sql`, dùng PHP 8.2+ và MySQL 8.0+.
2. **Hosting PHP/MySQL**: Upload nội dung thư mục `app/public/` lên `public_html`, cập nhật thông tin kết nối DB trong `app/public/config.php` (hoặc biến môi trường `LASOTUVI_DB_*`). Hệ thống tự động khởi tạo bảng và dữ liệu mẫu ở lần truy cập đầu tiên.
3. **Đăng nhập mặc định**: `admin` / `admin123` (hãy đổi mật khẩu ngay trong mục **Cài đặt & Sao lưu**).
