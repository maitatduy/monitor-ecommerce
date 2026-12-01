<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$id = get_id();

if ($id === null || !array_key_exists($id, $orders)) {
    show_not_found('Đơn hàng này không tồn tại.');
}

$order = $orders[$id];
$page_title = 'Đơn ' . $order['code'] . ' - Monito';
$page_description = 'Chi tiết đơn hàng tại Monito.';
$page_styles = ['shop.css'];
$account_page = 'orders';
$asset_base = '';

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <div class="page-heading">
            <h1>Đơn <?= e($order['code']) ?></h1>
            <span class="order-status order-status--<?= e($order['status']) ?>"><?= e($order_statuses[$order['status']]) ?></span>
        </div>
        <p class="form-message">Đây là đơn hàng mẫu.</p>
        <div class="account-layout">
            <?php require __DIR__ . '/../includes/partials/account-nav.php'; ?>
            <div class="checkout-form">
                <section class="shop-panel" aria-labelledby="san-pham-trong-don">
                    <h2 id="san-pham-trong-don">Sản phẩm</h2>
                    <?php require __DIR__ . '/../includes/partials/order-items.php'; ?>
                </section>
                <section class="shop-panel" aria-labelledby="thong-tin-don">
                    <h2 id="thong-tin-don">Thông tin nhận hàng</h2>
                    <dl class="info-list">
                        <div><dt>Ngày đặt</dt><dd><?= e($order['date']) ?></dd></div>
                        <div><dt>Người nhận</dt><dd><?= e($order['customer']) ?></dd></div>
                        <div><dt>Số điện thoại</dt><dd><?= e($order['phone']) ?></dd></div>
                        <div><dt>Địa chỉ</dt><dd><?= e($order['address']) ?></dd></div>
                        <div><dt>Thanh toán</dt><dd><?= e($payment_methods[$order['payment']]) ?></dd></div>
                        <?php if ($order['note'] !== ''): ?>
                            <div><dt>Ghi chú</dt><dd><?= e($order['note']) ?></dd></div>
                        <?php endif; ?>
                    </dl>
                </section>
                <a class="text-link" href="orders.php">Quay lại danh sách đơn hàng</a>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
