<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

start_session();

if (current_user() !== null) {
    redirect('account.php');
}

$full_name = '';
$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = post_text('full_name');
    $email = strtolower(post_text('email'));
    $password = post_password('password');

    if (!is_valid_csrf()) {
        http_response_code(403);
        $errors[] = SESSION_EXPIRED_MESSAGE;
    } else {
        $errors = array_filter([
            validate_full_name($full_name),
            validate_email($email),
            validate_new_password($password),
            !hash_equals($password, post_password('password_confirmation')) ? 'Mật khẩu nhập lại chưa khớp.' : null,
        ]);

        if ($errors === []) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            try {
                run_query(
                    'INSERT INTO users (full_name, email, password_hash) VALUES (:full_name, :email, :password_hash)',
                    ['full_name' => $full_name, 'email' => $email, 'password_hash' => $password_hash]
                );
                login_user((int) db()->lastInsertId(), $password_hash);
                set_flash('Tạo tài khoản thành công.');
                redirect(take_next_page('customer', 'account.php'));
            } catch (PDOException $exception) {
                if (($exception->errorInfo[1] ?? null) !== 1062) {
                    throw $exception;
                }

                $errors[] = 'Email này đã được sử dụng.';
            }
        }

        http_response_code(422);
    }
}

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

            <form class="auth__form" method="post">
                <?= csrf_field() ?>
                <?php require __DIR__ . '/../includes/partials/form-errors.php'; ?>
                <div class="field">
                    <label for="register-name">Họ và tên</label>
                    <input class="input" id="register-name" name="full_name" type="text" value="<?= e($full_name) ?>" placeholder="Nhập họ và tên" autocomplete="name" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="register-email">Email</label>
                    <input class="input" id="register-email" name="email" type="email" value="<?= e($email) ?>" maxlength="190" placeholder="Nhập email của bạn" autocomplete="username" required>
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
            </form>

            <p class="auth__switch">Bạn đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
