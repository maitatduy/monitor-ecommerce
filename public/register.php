<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Đăng ký - Monito';
$page_description = 'Tạo tài khoản và tham gia cộng đồng Monito.';
$page_styles = ['auth.css'];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container auth">
        <?php require __DIR__ . '/../includes/partials/auth-visual.php'; ?>
        <section class="auth__panel" aria-labelledby="tieu-de-dang-ky">
            <h1 class="auth__title" id="tieu-de-dang-ky">Tham gia cộng đồng</h1>
            <p class="auth__intro">Tạo tài khoản để đồng hành cùng Monito.</p>

            <form class="auth__form" method="post" data-demo-form>
                <div class="field">
                    <label for="register-name">Họ và tên</label>
                    <input class="input" id="register-name" name="full_name" type="text" placeholder="Nhập họ và tên" autocomplete="name" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="register-email">Email</label>
                    <input class="input" id="register-email" name="email" type="email" placeholder="Nhập email của bạn" autocomplete="username" required>
                </div>
                <div class="field">
                    <label for="register-password">Mật khẩu</label>
                    <div class="password-field">
                        <input class="input" id="register-password" name="password" type="password" placeholder="Tạo mật khẩu" autocomplete="new-password" minlength="8" aria-describedby="register-password-hint" required>
                        <button class="password-field__toggle" type="button" aria-controls="register-password" aria-label="Hiện mật khẩu" data-password-toggle hidden>Hiện</button>
                    </div>
                    <p class="field__hint" id="register-password-hint">Mật khẩu có ít nhất 8 ký tự.</p>
                </div>
                <div class="field">
                    <label for="register-password-confirmation">Nhập lại mật khẩu</label>
                    <div class="password-field">
                        <input class="input" id="register-password-confirmation" name="password_confirmation" type="password" placeholder="Nhập lại mật khẩu" autocomplete="new-password" minlength="8" required>
                        <button class="password-field__toggle" type="button" aria-controls="register-password-confirmation" aria-label="Hiện mật khẩu" data-password-toggle hidden>Hiện</button>
                    </div>
                </div>
                <button class="button button--primary" type="submit">Đăng ký</button>
                <p class="form-message" role="status" hidden>Chức năng đăng ký đang được phát triển. Thông tin của bạn chưa được gửi đi.</p>
            </form>

            <p class="auth__switch">Bạn đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
