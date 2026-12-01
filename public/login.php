<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

start_session();

$signed_in = current_user();

if ($signed_in !== null) {
    redirect('account.php');
}

$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(post_text('email'));

    if (!is_valid_csrf()) {
        http_response_code(403);
        $errors[] = SESSION_EXPIRED_MESSAGE;
    } else {
        $error = attempt_login($email, post_password('password'));

        if ($error === null) {
            redirect(take_next_page('customer', 'account.php'));
        }

        http_response_code(422);
        $errors[] = $error;
    }
}

$page_title = 'Đăng nhập - Monito';
$page_description = 'Đăng nhập tài khoản Monito.';
$page_styles = ['auth.css'];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container auth">
        <?php require __DIR__ . '/../includes/partials/auth-visual.php'; ?>
        <section class="auth__panel" aria-labelledby="tieu-de-dang-nhap">
            <h1 class="auth__title" id="tieu-de-dang-nhap">Chào mừng bạn trở lại!</h1>
            <p class="auth__intro">Đăng nhập để tiếp tục cùng Monito.</p>

            <form class="auth__form" method="post">
                <?= csrf_field() ?>
                <?php require __DIR__ . '/../includes/partials/form-errors.php'; ?>
                <div class="field">
                    <label for="login-email">Email</label>
                    <input class="input" id="login-email" name="email" type="email" value="<?= e($email) ?>" maxlength="190" placeholder="Nhập email của bạn" autocomplete="username" required>
                </div>
                <div class="field">
                    <label for="login-password">Mật khẩu</label>
                    <div class="password-field">
                        <input class="input" id="login-password" name="password" type="password" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                        <button class="password-field__toggle" type="button" aria-controls="login-password" aria-label="Hiện mật khẩu" data-password-toggle hidden>Hiện</button>
                    </div>
                </div>
                <a class="auth__forgot" href="forgot-password.php">Quên mật khẩu?</a>
                <button class="button button--primary" type="submit">Đăng nhập</button>
            </form>

            <p class="auth__switch">Bạn chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
