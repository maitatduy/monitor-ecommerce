<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/queries.php';

$user = require_login();

$page_title = 'Đơn hàng của tôi - Monito';
$page_description = 'Danh sách đơn hàng tại Monito.';
$page_styles = ['shop.css'];
$account_page = 'orders';
$orders = get_orders($user['id']);

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <div class="page-heading"><h1>Đơn hàng của tôi</h1></div>
        <div class="account-layout">
            <?php require __DIR__ . '/../includes/partials/account-nav.php'; ?>
            <?php if ($orders === []): ?>
                <div class="empty-state">
                    <h2>Bạn chưa có đơn hàng</h2>
                    <p>Đơn đặt thử không được lưu vào tài khoản.</p>
                    <a class="button button--primary" href="products.php">Xem sản phẩm</a>
                </div>
            <?php else: ?>
            <ul class="order-list">
                <?php foreach ($orders as $order): ?>
                    <li class="shop-panel">
                        <div class="order-list__header">
                            <h2>Đơn <?= e($order['code']) ?></h2>
                            <span class="order-status order-status--<?= e($order['status']) ?>"><?= e(ORDER_STATUSES[$order['status']]) ?></span>
                        </div>
                        <p class="text-muted">Ngày đặt: <?= e(format_date($order['created_at'])) ?> • <?= e($order['item_count']) ?> loại sản phẩm</p>
                        <div class="order-list__header">
                            <strong><?= e(format_price($order['total'])) ?></strong>
                            <a class="text-link" href="order-detail.php?id=<?= e($order['id']) ?>" aria-label="Xem chi tiết đơn <?= e($order['code']) ?>">Xem chi tiết</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
