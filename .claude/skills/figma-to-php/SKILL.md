---
name: figma-to-php
description: Chuyển một trang, section hoặc component từ Figma thành PHP, HTML, CSS và JavaScript thuần cho dự án Monito. Dùng khi người dùng gửi link Figma hoặc yêu cầu làm, sửa giao diện theo thiết kế.
---

# Làm giao diện từ Figma

## 1. Xác định phạm vi

- Đọc `CLAUDE.md` và `docs/DESIGN.md`. Lấy node từ link người dùng gửi hoặc từ bảng trong `docs/DESIGN.md`. Đổi `8-32` trong link thành `8:32`.
- Nếu chưa chốt font thay cho SVN-Gilroy, hoặc cần làm Homepage mobile mà chưa chọn bản thiết kế, hỏi người dùng trước. Khi họ đã chọn, ghi lại vào `docs/DESIGN.md`.
- Tìm partial, CSS và asset có sẵn để dùng lại.

## 2. Đọc thiết kế

1. Gọi `create_session` của Figma và dùng `sessionId` trả về cho các lần gọi sau.
2. Đọc skill `figma-design-to-code`. Nếu máy không có, đọc resource `skill://figma/figma-design-to-code/SKILL.md` từ MCP server `figma`. Bắt buộc làm trước khi gọi `get_design_context`.
3. Gọi `get_design_context` cho từng section, không lấy cả trang lớn trong một lần. Giữ ảnh chụp để đối chiếu và truyền `skillNames` theo hướng dẫn vừa đọc.
4. Nếu kết quả bị rút gọn, gọi tiếp cho các node con đang hiển thị. Đọc thêm bản mobile tương ứng nếu có.

Nếu không truy cập được Figma, báo cho người dùng. Không tự đoán thiết kế.

## 3. Viết code

- Code Figma trả về chỉ để tham khảo. Chuyển nó thành PHP, HTML và CSS thuần, không đưa React hay Tailwind vào dự án.
- Dùng Flexbox hoặc Grid. Chỉ dùng `position: absolute` cho phần trang trí hoặc phần thật sự chồng lên nhau.
- Dùng token trong `docs/DESIGN.md`. Giá trị riêng của node thì lấy từ design context.
- Tách partial khi phần đó được dùng ở nhiều nơi. Truyền dữ liệu vào partial bằng biến và escape bằng `e()`.
- Nếu chưa có database, đặt dữ liệu mẫu thành mảng PHP ở đầu file trang, không viết lặp lại HTML.
- Tải asset được cung cấp vào `public/assets/` theo hướng dẫn trong kết quả, đặt tên dễ hiểu. Không dùng ảnh chụp cả section làm giao diện và không để URL tạm trong code.
- Phần tương tác phải dùng được bằng bàn phím. Chỉ viết JavaScript khi HTML và CSS không đủ.

## 4. Kiểm tra

- Chạy `php -l` cho các file PHP đã sửa.
- Chạy trang, so với ảnh Figma ở 1440px và 414px, rồi kiểm tra thêm 768px. Nếu phần đang làm không có bản thiết kế ở kích thước nào, chỉ kiểm tra layout co giãn ở kích thước đó.
- Kiểm tra ảnh, font, hover, focus và cuộn ngang. Sửa phần lệch trong phạm vi được giao.
- Tìm `figma.com/api/mcp/asset` trong `public/` và `includes/` để chắc chắn không còn URL tạm.
- Báo rõ phần khác thiết kế hoặc chưa kiểm tra được.

Sau mỗi phần hoàn chỉnh, commit và push theo mục Git trong `CLAUDE.md`.
