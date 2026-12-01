<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    show_error(405, 'Không thể đăng xuất', 'Vui lòng dùng nút Đăng xuất trên trang web.');
}

if (!is_valid_csrf()) {
    show_error(403, 'Không thể đăng xuất', SESSION_EXPIRED_MESSAGE);
}

logout_user();
redirect('index.php');
