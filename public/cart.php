<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$page_title = 'Giỏ hàng - Monito';
$page_description = 'Xem giỏ hàng của bạn tại Monito.';
$page_styles = ['shop.css'];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page" data-cart-page>
        <div class="page-heading">
            <h1>Giỏ hàng</h1>
        </div>
        <noscript><p class="form-message">Bạn cần bật JavaScript để sử dụng giỏ hàng.</p></noscript>

        <div class="empty-state" data-cart-empty hidden>
            <h2>Giỏ hàng đang trống</h2>
            <p>Hãy chọn sản phẩm phù hợp cho thú cưng của bạn.</p>
            <a class="button button--primary" href="products.php">Xem sản phẩm</a>
        </div>

        <div class="checkout-layout" data-cart-content hidden>
            <section class="shop-panel" aria-label="Sản phẩm trong giỏ">
                <ul class="cart-items" data-cart-items></ul>
            </section>
            <aside class="shop-panel" aria-labelledby="tom-tat-gio-hang">
                <h2 id="tom-tat-gio-hang">Tóm tắt</h2>
                <dl class="order-total">
                    <div><dt>Tạm tính</dt><dd data-cart-total></dd></div>
                    <div><dt>Phí giao hàng</dt><dd>Xác nhận sau</dd></div>
                </dl>
                <a class="button button--primary" href="checkout.php">Thanh toán</a>
                <a class="text-link" href="products.php">Tiếp tục mua hàng</a>
            </aside>
        </div>
    </div>
</main>

<template id="cart-item-template">
    <li>
        <img width="88" height="88" alt="">
        <div class="cart-item__info">
            <a data-name></a>
            <p data-price></p>
            <button class="text-link" type="button" data-remove>Xóa</button>
        </div>
        <input class="input quantity-input" type="number" min="1" max="99" step="1">
        <strong data-line-total></strong>
    </li>
</template>
<?php require __DIR__ . '/../includes/partials/product-data.php'; ?>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
