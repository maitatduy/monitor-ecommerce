---
description: Mở hoặc cập nhật PR từ nhánh hiện tại vào main, không merge
argument-hint: "[ghi chú cho PR]"
disable-model-invocation: true
---

Mở PR cho nhánh hiện tại. Ghi chú thêm, nếu có: $ARGUMENTS

1. Nếu đang ở `main`, báo cho người dùng và dừng. Nếu còn thay đổi chưa commit, liệt kê các file, nhắc dùng `/save-step` rồi dừng.
2. Chạy `git fetch origin`. Xem commit và diff giữa `origin/main` và `HEAD`. Nếu không có commit mới thì dừng.
3. Đọc nội dung các commit và diff. Nếu có thông tin bí mật hoặc dòng ghi công Claude/AI trong commit, dừng lại và hỏi người dùng.
4. Push nhánh bằng `git push -u origin HEAD`, không force push.
5. Tìm PR đang mở của nhánh này. Nếu đã có, cập nhật khi nội dung không còn đúng và giữ lại phần người dùng đã viết. Nếu chưa có, tạo PR vào `main`.
6. Tiêu đề PR viết bằng tiếng Anh theo Conventional Commits. Nội dung viết bằng tiếng Việt, gồm:
   - **Thay đổi:** những gì đã làm
   - **Kiểm tra:** những gì đã chạy và kết quả, cùng phần chưa kiểm tra
   - **Lưu ý:** việc cần làm sau khi merge, nếu có
7. **Không thêm dòng ghi công Claude/AI.** Không merge và không bật auto-merge.
8. Gửi link PR cho người dùng.
