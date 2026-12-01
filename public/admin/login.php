<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';

require_local_access();

$page_title = 'Đăng nhập';

require __DIR__ . '/../../includes/admin/head.php';
?>
<body class="admin-login">
<main class="admin-login__panel">
    <a class="logo" href="../index.php" aria-label="Monito - Trang chủ">
        <img class="logo__wordmark" src="../assets/images/icons/logo-wordmark.svg" alt="">
        <img class="logo__tagline" src="../assets/images/icons/logo-tagline.svg" alt="">
    </a>
    <h1>Đăng nhập quản trị</h1>
    <p class="admin-muted">Dành cho quản trị viên Monito.</p>
    <form class="admin-form" method="post" data-demo-form>
        <div class="field">
            <label for="admin-email">Email</label>
            <input class="input" id="admin-email" name="email" type="email" placeholder="Nhập email" autocomplete="username" required>
        </div>
        <div class="field">
            <label for="admin-password">Mật khẩu</label>
            <div class="password-field">
                <input class="input" id="admin-password" name="password" type="password" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                <button class="password-field__toggle" type="button" aria-controls="admin-password" aria-label="Hiện mật khẩu" data-password-toggle hidden>Hiện</button>
            </div>
        </div>
        <button class="button button--primary" type="submit">Đăng nhập</button>
        <p class="form-message" role="status" hidden>Chức năng đăng nhập đang được phát triển. Thông tin của bạn chưa được gửi đi.</p>
    </form>
    <a class="admin-link" href="index.php">Xem giao diện quản trị mẫu</a>
</main>
</body>
</html>
