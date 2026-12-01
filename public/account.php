<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$user = require_login();
$profile = [
    'full_name' => $user['full_name'],
    'phone' => $user['phone'] ?? '',
    'address' => $user['address'] ?? '',
];
$profile_errors = [];
$password_errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post_text('action');

    if ($action === 'profile') {
        $profile = [
            'full_name' => post_text('full_name'),
            'phone' => post_text('phone'),
            'address' => post_text('address'),
        ];

        if (!is_valid_csrf()) {
            http_response_code(403);
            $profile_errors[] = SESSION_EXPIRED_MESSAGE;
        } else {
            $profile_errors = array_filter([
                validate_full_name($profile['full_name']),
                $profile['phone'] !== '' && !preg_match('/\A0[0-9]{9}\z/', $profile['phone'])
                    ? 'Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.'
                    : null,
                mb_strlen($profile['address']) > 255 ? 'Địa chỉ không được dài quá 255 ký tự.' : null,
            ]);

            if ($profile_errors === []) {
                run_query(
                    'UPDATE users SET full_name = :full_name, phone = :phone, address = :address WHERE id = :id',
                    [
                        'full_name' => $profile['full_name'],
                        'phone' => $profile['phone'] === '' ? null : $profile['phone'],
                        'address' => $profile['address'] === '' ? null : $profile['address'],
                        'id' => $user['id'],
                    ]
                );
                set_flash('Đã lưu thông tin cá nhân.');
                redirect('account.php');
            }

            http_response_code(422);
        }
    } elseif ($action === 'password') {
        $current_password = post_password('current_password');
        $new_password = post_password('new_password');

        if (!is_valid_csrf()) {
            http_response_code(403);
            $password_errors[] = SESSION_EXPIRED_MESSAGE;
        } else {
            $password_errors = array_filter([
                validate_new_password($new_password),
                !hash_equals($new_password, post_password('password_confirmation')) ? 'Mật khẩu nhập lại chưa khớp.' : null,
            ]);

            if ($password_errors === []) {
                $is_valid = verify_password($user['email'], $current_password, $user['password_hash']);

                if ($is_valid === null) {
                    $password_errors[] = 'Bạn đã thử quá nhiều lần. Vui lòng chờ ' . LOGIN_WINDOW_MINUTES . ' phút rồi thử lại.';
                } elseif (!$is_valid) {
                    $password_errors[] = 'Mật khẩu hiện tại không đúng.';
                }
            }

            if ($password_errors === []) {
                $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                run_query(
                    'UPDATE users SET password_hash = :password_hash WHERE id = :id',
                    ['password_hash' => $password_hash, 'id' => $user['id']]
                );
                clear_login_attempts($user['email']);
                login_user($user['id'], $password_hash);
                set_flash('Đã đổi mật khẩu. Các thiết bị khác đã được đăng xuất.');
                redirect('account.php');
            }

            http_response_code(422);
        }
    } else {
        http_response_code(400);
        $profile_errors[] = 'Yêu cầu không hợp lệ.';
    }
}

$flash = take_flash();
$page_title = 'Tài khoản - Monito';
$page_description = 'Thông tin tài khoản Monito.';
$page_styles = ['shop.css'];
$account_page = 'account';

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <div class="page-heading"><h1>Tài khoản của tôi</h1></div>
        <?php if ($flash !== null): ?>
            <p class="form-message form-message--success" role="status"><?= e($flash) ?></p>
        <?php endif; ?>
        <div class="account-layout">
            <?php require __DIR__ . '/../includes/partials/account-nav.php'; ?>
            <div class="checkout-form">
                <form class="shop-panel" method="post">
                    <h2>Thông tin cá nhân</h2>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="profile">
                    <?php $errors = $profile_errors; ?>
                    <?php require __DIR__ . '/../includes/partials/form-errors.php'; ?>
                    <div class="form-grid">
                        <div class="field">
                            <label for="account-name">Họ và tên</label>
                            <input class="input" id="account-name" name="full_name" value="<?= e($profile['full_name']) ?>" autocomplete="name" maxlength="100" required>
                        </div>
                        <div class="field">
                            <label for="account-phone">Số điện thoại</label>
                            <input class="input" id="account-phone" name="phone" type="tel" value="<?= e($profile['phone']) ?>" autocomplete="tel" pattern="0[0-9]{9}" title="Nhập 10 chữ số, bắt đầu bằng số 0">
                        </div>
                        <div class="field form-grid__full">
                            <label for="account-email">Email</label>
                            <input class="input" id="account-email" type="email" value="<?= e($user['email']) ?>" autocomplete="email" aria-describedby="account-email-hint" readonly>
                            <p class="field__hint" id="account-email-hint">Email dùng để đăng nhập và hiện chưa thể thay đổi.</p>
                        </div>
                        <div class="field form-grid__full">
                            <label for="account-address">Địa chỉ</label>
                            <input class="input" id="account-address" name="address" value="<?= e($profile['address']) ?>" autocomplete="street-address" maxlength="255">
                        </div>
                    </div>
                    <button class="button button--primary" type="submit">Lưu thay đổi</button>
                </form>

                <form class="shop-panel" method="post">
                    <h2>Đổi mật khẩu</h2>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="password">
                    <?php $errors = $password_errors; ?>
                    <?php require __DIR__ . '/../includes/partials/form-errors.php'; ?>
                    <div class="form-grid">
                        <div class="field form-grid__full">
                            <label for="current-password">Mật khẩu hiện tại</label>
                            <input class="input" id="current-password" name="current_password" type="password" autocomplete="current-password" required>
                        </div>
                        <div class="field">
                            <label for="register-password">Mật khẩu mới</label>
                            <input class="input" id="register-password" name="new_password" type="password" autocomplete="new-password" minlength="8" required>
                        </div>
                        <div class="field">
                            <label for="register-password-confirmation">Nhập lại mật khẩu mới</label>
                            <input class="input" id="register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                        </div>
                    </div>
                    <button class="button button--primary" type="submit">Đổi mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
