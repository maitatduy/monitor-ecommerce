---
description: Kiểm tra, commit và push phần việc vừa hoàn thành
argument-hint: "[mô tả ngắn]"
disable-model-invocation: true
---

Lưu phần việc vừa hoàn thành. Mô tả thêm, nếu có: $ARGUMENTS

1. Xem `git status -sb`, `git diff`, `git diff --cached` và các file mới chưa được theo dõi. Nếu không còn thay đổi và không có commit chưa push thì báo lại rồi dừng. Nếu chỉ còn commit chưa push, chuyển đến bước 6.
2. Nếu đang ở `main`, tạo nhánh phù hợp trước khi commit.
3. Kiểm tra thông tin bí mật. Nếu phát hiện, dừng lại và báo tên file, không in giá trị bí mật.
4. Chạy `php -l` cho các file PHP đã sửa và các kiểm tra liên quan khác. Nếu có lỗi thì không commit, báo lỗi cho người dùng. Nếu thiếu công cụ để kiểm tra, vẫn có thể tiếp tục nhưng phải nói rõ phần chưa kiểm tra.
5. Add từng file liên quan, không dùng `git add .` hoặc `git add -A`. Nếu có nhiều nội dung khác nhau, tách thành nhiều commit. Viết message tiếng Anh theo Conventional Commits. **Không thêm `Co-Authored-By` hoặc dòng ghi công Claude/AI.**
6. Trước khi push, đọc nội dung các commit chưa push. Nếu commit nào có dòng ghi công, dừng lại và hỏi người dùng.
7. Push lên nhánh hiện tại, dùng `git push -u origin HEAD` nếu chưa có upstream. Không force push. Nếu push bị từ chối, báo nguyên nhân và không tự viết lại lịch sử.
8. Báo hash, commit message, tên nhánh, kết quả kiểm tra và kết quả push.
