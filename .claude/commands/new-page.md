---
description: Làm một trang hoặc section mới từ thiết kế Figma
argument-hint: "<tên trang hoặc section> [link Figma]"
disable-model-invocation: true
---

Làm phần giao diện sau: $ARGUMENTS

1. Nếu chưa có tên trang hoặc section, hỏi người dùng rồi dừng. Nếu không có link, tìm node trong `docs/DESIGN.md`. Nếu không tìm thấy node, hỏi link.
2. Chạy `git status -sb`. Nếu có thay đổi chưa commit không thuộc việc này, hỏi người dùng trước khi đổi nhánh.
3. Nếu đang ở nhánh của chính phần việc này thì làm tiếp. Nếu không, cập nhật `main` bằng `git switch main` và `git pull --ff-only`, rồi tạo nhánh `feat/<tên-ngắn>`.
4. Dùng skill `figma-to-php`. Nếu cần database hoặc xử lý dữ liệu, dùng thêm skill `php-feature`.
5. Chia việc thành các bước nhỏ. Xong và kiểm tra mỗi bước thì commit và push theo `CLAUDE.md`.
6. Báo file đã thay đổi, kết quả kiểm tra và phần chưa làm. Nhắc người dùng dùng `/open-pr` khi muốn mở PR.
