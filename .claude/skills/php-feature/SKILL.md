---
name: php-feature
description: Làm hoặc sửa chức năng bằng PHP thuần, PDO và MySQL cho dự án Monito, ví dụ danh sách, lọc, tìm kiếm, phân trang, chi tiết, form, đăng nhập hoặc thay đổi database. Không dùng cho việc chỉ chỉnh giao diện.
---

# Làm chức năng PHP

## 1. Hiểu yêu cầu

- Đọc `CLAUDE.md`, các file liên quan và `database/schema.sql` nếu đã có.
- Xác định input, kết quả, trường hợp lỗi và người được phép sử dụng.
- Hỏi người dùng nếu thiếu quy tắc nghiệp vụ quan trọng. Thiết kế hiện có nút liên hệ và chat nhưng không có giỏ hàng hay thanh toán, nên không tự thêm hai phần này.

## 2. Database

Bỏ qua bước này nếu không cần thay đổi dữ liệu.

- Dùng InnoDB và `utf8mb4`. Bảng dùng `snake_case` số nhiều, khóa chính là `id`.
- Lưu giá VND bằng `INT UNSIGNED` hoặc `BIGINT UNSIGNED`, không dùng `FLOAT`.
- Thêm khóa ngoại, unique và index khi dữ liệu hoặc truy vấn thật sự cần.
- `database/schema.sql` mô tả cấu trúc cho bản cài mới, `database/seed.sql` chứa dữ liệu mẫu không nhạy cảm.
- Nếu database đã có dữ liệu cần giữ, viết thêm file `database/updates/YYYY-MM-DD-description.sql` và cập nhật cả `schema.sql`.
- Không chạy `DROP`, `TRUNCATE`, `DELETE` hàng loạt hay import đè dữ liệu khi người dùng chưa đồng ý.

## 3. Viết code

- Dùng chung một kết nối PDO trong `includes/db.php`, với `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `ATTR_EMULATE_PREPARES = false` và charset `utf8mb4`.
- Cấu hình lấy từ biến môi trường. PHP thuần không tự đọc file `.env`, nên không được coi như file đó đã được nạp.
- Viết hàm nhỏ, dễ đọc. Chỉ tách file khi code được dùng lại hoặc file trang đã khó đọc.
- Bind mọi giá trị. Với `IN (...)`, tạo đúng số placeholder và xử lý mảng rỗng. Với `ORDER BY`, chọn từ danh sách cho phép.
- Với `LIMIT` và `OFFSET`, kiểm tra số nguyên, giới hạn khoảng giá trị và bind bằng `PDO::PARAM_INT`.
- Bộ lọc và tìm kiếm dùng GET, giữ các điều kiện đang chọn khi chuyển trang. Tạo query string bằng `http_build_query()` và escape khi in ra HTML.
- Thao tác thay đổi dữ liệu dùng POST, kiểm tra CSRF, quyền và input. Khi thành công, chuyển hướng bằng `303` rồi gọi `exit`.
- ID sai định dạng trả về `400`, không có dữ liệu trả về `404`. Lỗi hệ thống được ghi log, người dùng chỉ thấy thông báo chung.
- Dùng transaction khi nhiều thao tác ghi phải cùng thành công.
- Nếu có upload ảnh: giới hạn dung lượng, kiểm tra MIME bằng `finfo`, chỉ nhận loại ảnh cho phép, tự đặt tên file ngẫu nhiên và không cho chạy PHP trong thư mục upload.

## 4. Kiểm tra

- Chạy `php -l` cho mọi file PHP đã sửa.
- Thử trường hợp đúng, input trống, input sai, không có dữ liệu và không có quyền nếu áp dụng.
- Thử ký tự `'`, `"` và `<script>` ở input liên quan để kiểm tra truy vấn và escape.
- Nếu không có PHP hoặc MySQL để chạy thử, nói rõ phần nào chưa kiểm tra.

Sau mỗi phần hoàn chỉnh, commit và push theo mục Git trong `CLAUDE.md`.
