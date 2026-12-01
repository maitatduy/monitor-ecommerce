<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Tài khoản - Monito';
$page_description = 'Thông tin tài khoản Monito.';
$page_styles = ['shop.css'];
$account_page = 'account';

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <div class="page-heading"><h1>Tài khoản của tôi</h1></div>
        <p class="form-message">Đây là tài khoản mẫu. Thông tin chưa được lưu.</p>
        <div class="account-layout">
            <?php require __DIR__ . '/../includes/partials/account-nav.php'; ?>
            <div class="checkout-form">
                <form class="shop-panel" method="post" data-demo-form>
                    <h2>Thông tin cá nhân</h2>
                    <div class="form-grid">
                        <div class="field">
                            <label for="account-name">Họ và tên</label>
                            <input class="input" id="account-name" name="full_name" value="Khách hàng mẫu 1" autocomplete="name" required>
                        </div>
                        <div class="field">
                            <label for="account-phone">Số điện thoại</label>
                            <input class="input" id="account-phone" name="phone" type="tel" value="0000000001" autocomplete="tel" pattern="[0-9]{10}" title="Nhập số điện thoại gồm 10 chữ số">
                        </div>
                        <div class="field form-grid__full">
                            <label for="account-email">Email</label>
                            <input class="input" id="account-email" name="email" type="email" value="khach1@example.com" autocomplete="email" required>
                        </div>
                        <div class="field form-grid__full">
                            <label for="account-address">Địa chỉ</label>
                            <input class="input" id="account-address" name="address" value="Địa chỉ mẫu 1" autocomplete="street-address">
                        </div>
                    </div>
                    <p class="form-message" role="status" hidden>Chức năng lưu đang được phát triển. Thông tin của bạn chưa được gửi đi.</p>
                    <button class="button button--primary" type="submit">Lưu thay đổi</button>
                </form>

                <form class="shop-panel" method="post" data-demo-form>
                    <h2>Đổi mật khẩu</h2>
                    <div class="form-grid">
                        <div class="field">
                            <label for="current-password">Mật khẩu hiện tại</label>
                            <input class="input" id="current-password" name="current_password" type="password" autocomplete="current-password" required>
                        </div>
                        <div class="field">
                            <label for="new-password">Mật khẩu mới</label>
                            <input class="input" id="new-password" name="new_password" type="password" autocomplete="new-password" minlength="8" required>
                        </div>
                    </div>
                    <p class="form-message" role="status" hidden>Chức năng đổi mật khẩu đang được phát triển. Thông tin của bạn chưa được gửi đi.</p>
                    <button class="button button--primary" type="submit">Đổi mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
