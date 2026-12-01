<?php

declare(strict_types=1);

require_once __DIR__ . '/../sample-data.php';

$categories = [
    ['name' => 'Chó nhỏ', 'type' => 'pet'],
    ['name' => 'Chó lớn', 'type' => 'pet'],
    ['name' => 'Thức ăn cho chó', 'type' => 'product'],
    ['name' => 'Thức ăn cho mèo', 'type' => 'product'],
    ['name' => 'Đồ chơi', 'type' => 'product'],
    ['name' => 'Trang phục', 'type' => 'product'],
];

$posts = [
    ['title' => 'Pomeranian là giống chó gì? Cách nhận biết chó Pomeranian', 'excerpt' => 'Tìm hiểu đặc điểm và cách nhận biết giống chó Pomeranian.', 'content' => '', 'date' => '28/11/2026', 'status' => 'published'],
    ['title' => 'Chế độ ăn cho chó mà bạn cần biết', 'excerpt' => 'Những lưu ý cơ bản khi xây dựng khẩu phần ăn cho chó.', 'content' => '', 'date' => '25/11/2026', 'status' => 'published'],
    ['title' => 'Vì sao chó cắn phá đồ đạc và cách phòng tránh', 'excerpt' => 'Nguyên nhân khiến chó cắn phá đồ đạc và cách xử lý.', 'content' => '', 'date' => '20/11/2026', 'status' => 'draft'],
];

$contacts = [
    ['name' => 'Khách hàng mẫu 1', 'email' => 'khach1@example.com', 'subject' => 'Hỏi về Poodle Tiny', 'message' => 'Mình muốn biết thêm thông tin về bé Poodle Tiny màu vàng.', 'date' => '01/12/2026', 'status' => 'new'],
    ['name' => 'Khách hàng mẫu 2', 'email' => 'khach2@example.com', 'subject' => 'Thức ăn cho mèo', 'message' => 'Cửa hàng còn thức ăn Reflex Plus loại 1,5kg không?', 'date' => '30/11/2026', 'status' => 'new'],
    ['name' => 'Khách hàng mẫu 3', 'email' => 'khach3@example.com', 'subject' => 'Giấy chứng nhận', 'message' => 'Mình muốn hỏi về giấy chứng nhận của thú cưng.', 'date' => '28/11/2026', 'status' => 'replied'],
];

$subscribers = [
    ['email' => 'nhantin1@example.com', 'date' => '01/12/2026'],
    ['email' => 'nhantin2@example.com', 'date' => '29/11/2026'],
    ['email' => 'nhantin3@example.com', 'date' => '27/11/2026'],
    ['email' => 'nhantin4@example.com', 'date' => '24/11/2026'],
];

$users = [
    ['name' => 'Quản trị viên mẫu', 'email' => 'admin@example.com', 'role' => 'admin', 'date' => '01/11/2026'],
    ['name' => 'Khách hàng mẫu 1', 'email' => 'khach1@example.com', 'role' => 'customer', 'date' => '15/11/2026'],
    ['name' => 'Khách hàng mẫu 2', 'email' => 'khach2@example.com', 'role' => 'customer', 'date' => '22/11/2026'],
    ['name' => 'Khách hàng mẫu 3', 'email' => 'khach3@example.com', 'role' => 'customer', 'date' => '26/11/2026'],
];
