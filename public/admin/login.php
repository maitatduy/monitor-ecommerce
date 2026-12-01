<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';

start_session();

$signed_in = current_user();

if ($signed_in !== null && $signed_in['role'] === 'admin') {
    redirect('index.php');
}

$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(post_text('email'));

    if (!is_valid_csrf()) {
        http_response_code(403);
        $errors[] = SESSION_EXPIRED_MESSAGE;
    } else {
        $error = attempt_login($email, post_password('password'), 'admin');

        if ($error === null) {
            redirect(take_next_page('admin', 'index.php'));
        }

        http_response_code(422);
        $errors[] = $error;
    }
}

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
    <form class="admin-form" method="post">
        <?= csrf_field() ?>
        <?php require __DIR__ . '/../../includes/partials/form-errors.php'; ?>
        <div class="field">
            <label for="admin-email">Email</label>
            <input class="input" id="admin-email" name="email" type="email" value="<?= e($email) ?>" maxlength="190" placeholder="Nhập email" autocomplete="username" required>
        </div>
        <div class="field">
            <label for="admin-password">Mật khẩu</label>
            <div class="password-field">
                <input class="input" id="admin-password" name="password" type="password" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                <button class="password-field__toggle" type="button" aria-controls="admin-password" aria-label="Hiện mật khẩu" data-password-toggle hidden>Hiện</button>
            </div>
        </div>
        <button class="button button--primary" type="submit">Đăng nhập</button>
    </form>
    <a class="admin-link" href="../index.php">Về trang chủ</a>
</main>
</body>
</html>
