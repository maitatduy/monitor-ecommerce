<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$page_title = 'Thanh toán - Monito';
$page_description = 'Nhập thông tin nhận hàng và chọn cách thanh toán.';
$page_styles = ['shop.css'];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page" data-checkout-page>
        <div class="page-heading">
            <h1>Thanh toán</h1>
        </div>
        <noscript><p class="form-message">Bạn cần bật JavaScript để thanh toán.</p></noscript>

        <div class="empty-state" data-cart-empty hidden>
            <h2>Chưa có sản phẩm để thanh toán</h2>
            <a class="button button--primary" href="products.php">Xem sản phẩm</a>
        </div>

        <form class="checkout-layout" method="post" data-checkout-form data-cart-content hidden>
            <div class="checkout-form">
                <section class="shop-panel" aria-labelledby="thong-tin-nhan-hang">
                    <h2 id="thong-tin-nhan-hang">Thông tin nhận hàng</h2>
                    <div class="form-grid">
                        <div class="field">
                            <label for="checkout-name">Họ và tên</label>
                            <input class="input" id="checkout-name" name="full_name" autocomplete="name" maxlength="100" required>
                        </div>
                        <div class="field">
                            <label for="checkout-phone">Số điện thoại</label>
                            <input class="input" id="checkout-phone" name="phone" type="tel" autocomplete="tel" pattern="[0-9]{10}" title="Nhập số điện thoại gồm 10 chữ số" required>
                        </div>
                        <div class="field form-grid__full">
                            <label for="checkout-email">Email</label>
                            <input class="input" id="checkout-email" name="email" type="email" autocomplete="email" required>
                        </div>
                        <div class="field form-grid__full">
                            <label for="checkout-address">Địa chỉ nhận hàng</label>
                            <input class="input" id="checkout-address" name="address" autocomplete="street-address" maxlength="255" required>
                        </div>
                        <div class="field form-grid__full">
                            <label for="checkout-note">Ghi chú (không bắt buộc)</label>
                            <textarea class="input" id="checkout-note" name="note" maxlength="500"></textarea>
                        </div>
                    </div>
                </section>

                <fieldset class="shop-panel payment-options">
                    <legend>Cách thanh toán</legend>
                    <?php foreach ($payment_methods as $value => $label): ?>
                        <label>
                            <input type="radio" name="payment" value="<?= e($value) ?>"<?= $value === 'cod' ? ' checked' : '' ?> required>
                            <?= e($label) ?>
                        </label>
                    <?php endforeach; ?>
                    <p class="text-muted">Thông tin chuyển khoản sẽ được bổ sung khi chức năng thanh toán hoàn thiện.</p>
                </fieldset>
            </div>

            <aside class="shop-panel" aria-labelledby="don-hang-cua-ban">
                <h2 id="don-hang-cua-ban">Đơn hàng của bạn</h2>
                <ul class="checkout-items" data-checkout-items></ul>
                <dl class="order-total">
                    <div><dt>Tạm tính</dt><dd data-cart-total></dd></div>
                    <div><dt>Phí giao hàng</dt><dd>Xác nhận sau</dd></div>
                </dl>
                <p class="form-message">Đây là bản dùng thử. Đơn hàng và thông tin của bạn chưa được gửi đi.</p>
                <button class="button button--primary" type="submit">Đặt hàng thử</button>
                <a class="text-link" href="cart.php">Quay lại giỏ hàng</a>
            </aside>
        </form>
    </div>
</main>

<template id="checkout-item-template">
    <li>
        <span data-name></span>
        <strong data-line-total></strong>
    </li>
</template>
<?php require __DIR__ . '/../includes/partials/product-data.php'; ?>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
