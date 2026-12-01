# Monito Ecommerce

Website bán thú cưng và phụ kiện. Trả lời người dùng bằng tiếng Việt. Tên biến, hàm, file và commit message dùng tiếng Anh.

## Nguyên tắc

- Ưu tiên cách đơn giản nhất chạy được. Không thêm framework, thư viện, build tool, router hay lớp trừu tượng khi chưa được yêu cầu.
- Chỉ làm đúng phạm vi được giao. Thiếu thông tin nghiệp vụ thì hỏi, không tự bịa tính năng.
- Trước khi tạo partial, hàm hoặc class CSS mới, tìm cái có sẵn để dùng lại.

## Công nghệ

- PHP 8.2 trở lên, PHP thuần, không framework.
- MySQL 8, truy cập qua PDO.
- HTML, CSS thuần và JavaScript thuần, không cần bước build.

## Cấu trúc dự kiến

Chỉ tạo thư mục hoặc file khi cần dùng đến.

```
public/            Web root, mỗi trang là một file PHP
  index.php        Trang chủ
  category.php     Danh sách và bộ lọc
  product.php      Chi tiết, nhận ?id=
  assets/          css, js, images, fonts
includes/          Nằm ngoài web root
  config.php       Đọc cấu hình từ biến môi trường
  db.php           Tạo kết nối PDO
  functions.php    Hàm dùng chung, gồm e() và format_price()
  partials/        header, footer, product-card...
database/          schema.sql và seed.sql
docs/DESIGN.md     Design token và node ID Figma
```

## Quy ước PHP

- File PHP chỉ chứa logic bắt đầu bằng `declare(strict_types=1);`. Hàm và biến dùng `snake_case`, tên file dùng `kebab-case`.
- Trong file trang: xử lý request và truy vấn ở trên, HTML ở dưới. Không viết SQL trong partial.
- Dùng `require_once __DIR__ . '/...'` cho file logic. Partial lặp lại như product card dùng `require`.
- Giá lưu bằng số nguyên VND và hiển thị dạng `6.900.000 VND`.

## Bảo mật bắt buộc

- Mọi giá trị động trong SQL đi qua prepared statement. Tên cột và chiều sắp xếp phải lấy từ danh sách cho phép.
- Escape dữ liệu theo đúng ngữ cảnh. Với HTML, dùng `e()` bọc `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`.
- Kiểm tra input ở server. Form thay đổi dữ liệu dùng POST và CSRF token.
- Mật khẩu dùng `password_hash()` và `password_verify()`. Gọi `session_regenerate_id(true)` sau khi đăng nhập.
- Không commit `.env`, mật khẩu hay token. Không hiển thị lỗi PDO cho người dùng.

## Giao diện

- Đọc `docs/DESIGN.md` trước khi làm giao diện. Dùng CSS variables, không viết lại mã màu ở từng nơi.
- Làm mobile-first, dùng HTML ngữ nghĩa, có `alt`, label và trạng thái focus.
- Tải asset về `public/assets/`, không để URL tạm của Figma trong code.

## Chạy và kiểm tra

Dùng PHP cài trên máy (cần bật `pdo_mysql` khi làm database):

```
php -S localhost:8000 -t public
php -l public/index.php
```

Nếu `php` không có trên PATH, có thể dùng Docker từ PowerShell:

```
docker run --rm -p 8000:8000 -v "${PWD}:/app" -w /app php:8.3-cli php -S 0.0.0.0:8000 -t public
docker run --rm -v "${PWD}:/app" -w /app php:8.3-cli php -l public/index.php
```

Image `php:8.3-cli` chưa có `pdo_mysql`, nên chỉ dùng trực tiếp cho kiểm tra cú pháp và trang chưa cần database.

Trước khi báo xong: chạy `php -l` cho các file PHP đã sửa và mở thử trang liên quan. Nếu không chạy được, nói rõ phần nào chưa kiểm tra.

## Git

- Không commit trực tiếp lên `main`. Tạo nhánh `feat/...`, `fix/...`, `docs/...` hoặc `chore/...` từ `main` mới nhất.
- Xong và kiểm tra mỗi bước thì tự commit rồi push lên nhánh đang làm, không cần hỏi lại. Mỗi commit chỉ chứa một nội dung.
- Dùng Conventional Commits bằng tiếng Anh, ví dụ `feat: add product card`.
- **Không bao giờ** thêm `Co-Authored-By` hoặc dòng ghi công Claude/AI vào commit và PR.
- Xong một tính năng thì mở PR vào `main`. Người dùng tự merge, Claude không merge. Không force push.
- Chỉ add đúng các file liên quan và kiểm tra không có thông tin bí mật trước khi commit.

## Công cụ của dự án

- Skill `figma-to-php`: làm giao diện từ Figma.
- Skill `php-feature`: làm chức năng PHP và MySQL.
- Agent `php-reviewer`: kiểm tra lỗi và bảo mật, không sửa file. Chỉ gọi khi người dùng yêu cầu.
- Lệnh `/new-page`, `/save-step` và `/open-pr`.

Các skill cá nhân `frontend-coding`, `system-planner-backend`, `database-coding`, `api-coding`, `commit-to-github` và `save-context` được viết cho dự án khác (React, Spring Boot, HRM). Không dùng chúng ở đây; làm theo file này và các công cụ ở trên.
