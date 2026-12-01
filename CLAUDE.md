# Monito Ecommerce

Website bán thú cưng và phụ kiện. Trả lời người dùng bằng tiếng Việt. Tên biến, hàm, file và commit message dùng tiếng Anh.

## Nguyên tắc

- Ưu tiên cách đơn giản nhất chạy được. Không thêm framework, thư viện, build tool, router hay lớp trừu tượng khi chưa được yêu cầu.
- Chỉ làm đúng phạm vi được giao. Thiếu thông tin nghiệp vụ thì hỏi, không tự bịa tính năng.
- Trước khi tạo partial, hàm hoặc class CSS mới, tìm cái có sẵn để dùng lại.

## Công nghệ

- PHP 8.3 của XAMPP, PHP thuần, không framework.
- MariaDB 10.11 của XAMPP, truy cập qua PDO (`pdo_mysql`). Không dùng cú pháp chỉ có ở MySQL 8.
- HTML, CSS thuần và JavaScript thuần, không cần bước build.

## Cấu trúc dự kiến

Chỉ tạo thư mục hoặc file khi cần dùng đến.

```
public/            Web root, mỗi trang là một file PHP
  index.php        Trang chủ
  category.php     Danh sách thú cưng
  product.php      Chi tiết thú cưng, nhận ?id=
  products.php     Danh sách sản phẩm, có tìm kiếm, lọc và sắp xếp
  accessory.php    Chi tiết sản phẩm, nhận ?id=
  cart.php         Giỏ hàng, sau đó đến checkout.php và order-success.php
  admin/           Các trang quản trị
  assets/          css, js, images, fonts
includes/          Nằm ngoài web root
  config.php       Đọc cấu hình từ biến môi trường
  db.php           Tạo kết nối PDO
  auth.php         Phiên đăng nhập, phân quyền, CSRF và giới hạn đăng nhập
  functions.php    Hàm dùng chung và xử lý lỗi hệ thống
  options.php      Giới tính, màu, kích thước, thanh toán, trạng thái đơn
  queries.php      Các truy vấn dùng chung
  admin/           Layout của trang quản trị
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
- Trang cần đăng nhập gọi `require_login()`. Trang admin, trừ trang đăng nhập, gọi `require_admin()` trước khi đọc hoặc ghi dữ liệu. Dữ liệu của khách phải được lọc theo ID người đang đăng nhập.
- Form POST dùng `csrf_field()` và kiểm tra `is_valid_csrf()` trước khi thay đổi dữ liệu.
- Mật khẩu dùng `password_hash()` và `password_verify()`. Gọi `session_regenerate_id(true)` sau khi đăng nhập.
- Không commit `.env`, mật khẩu hay token. Không hiển thị lỗi PDO cho người dùng.

## Giao diện

- Đọc `docs/DESIGN.md` trước khi làm giao diện. Dùng CSS variables, không viết lại mã màu ở từng nơi.
- Dùng font Be Vietnam Pro. Mọi chữ hiển thị cho người dùng phải là tiếng Việt có dấu. Trang dùng `lang="vi"`.
- Làm mobile-first, dùng HTML ngữ nghĩa, có `alt`, label và trạng thái focus.
- Tải asset về `public/assets/`, không để URL tạm của Figma trong code.

## Chạy và kiểm tra

Dùng PHP của XAMPP. Đường dẫn mặc định là `C:\xampp`; nếu cài ở nơi khác thì thay đường dẫn tương ứng. Chạy từ thư mục gốc của dự án:

```
C:\xampp\php\php.exe -S localhost:8000 -t public
C:\xampp\php\php.exe -l public/index.php
```

Cần bật MySQL (MariaDB) trong XAMPP Control Panel. Không cần bật Apache khi dùng lệnh trên.

### Cài database lần đầu

Chỉ chạy khi chưa có database `monito`, không chạy để cập nhật database đang có dữ liệu. Chạy từng lệnh trong Command Prompt (cmd) tại thư mục gốc của dự án, không dùng PowerShell. Nếu một lệnh báo lỗi thì dừng lại:

```
C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -u root -e "CREATE DATABASE monito CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -u root --default-character-set=utf8mb4 monito < database\schema.sql
C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -u root --default-character-set=utf8mb4 monito < database\seed.sql
```

Dùng `<` để quá trình nhập dừng ở lỗi đầu tiên. Không dùng `source` vì lệnh này có thể chạy tiếp sau khi gặp lỗi. Mọi dòng trong `seed.sql` phải có `id` cố định.

### Cập nhật database đang có

Bản cài mới từ `schema.sql` đã có đủ các bảng nên không cần chạy các file trong `database/updates`. Với database đã cài trước đó, chạy từng file còn thiếu theo thứ tự ngày trong cmd, mỗi file chỉ chạy một lần:

```
C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -u root --default-character-set=utf8mb4 monito < database\updates\2026-12-01-add-login-attempts.sql
```

### Tạo tài khoản admin

Không có mật khẩu admin mặc định. Chạy lệnh sau trong terminal riêng, rồi tự nhập email và mật khẩu. Script cũng dùng được để đặt lại mật khẩu hoặc cấp quyền admin cho tài khoản đã có:

```
C:\xampp\php\php.exe database\create-admin.php
```

Mật khẩu hiện trên màn hình khi nhập. Không nhập mật khẩu vào khung chat hoặc truyền mật khẩu qua tham số dòng lệnh.

Kết nối mặc định là `root` không mật khẩu của XAMPP, chỉ dùng trên máy phát triển. Khi đưa lên server, tạo tài khoản database riêng và đặt các biến môi trường `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.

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
