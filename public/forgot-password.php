<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Quên mật khẩu - Monito';
$page_description = 'Yêu cầu đặt lại mật khẩu Monito.';
$page_styles = ['auth.css'];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container auth">
        <?php require __DIR__ . '/../includes/partials/auth-visual.php'; ?>
        <section class="auth__panel" aria-labelledby="tieu-de-quen-mat-khau">
            <h1 class="auth__title" id="tieu-de-quen-mat-khau">Quên mật khẩu?</h1>
            <p class="auth__intro">Nhập email bạn đã dùng để đăng ký tài khoản.</p>
            <form class="auth__form" method="post" data-demo-form>
                <div class="field">
                    <label for="forgot-email">Email</label>
                    <input class="input" id="forgot-email" name="email" type="email" placeholder="Nhập email của bạn" autocomplete="email" required>
                </div>
                <button class="button button--primary" type="submit">Gửi yêu cầu</button>
                <p class="form-message" role="status" hidden>Chức năng đặt lại mật khẩu đang được phát triển. Email của bạn chưa được gửi đi.</p>
            </form>
            <p class="auth__switch"><a href="login.php">Quay lại đăng nhập</a></p>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
