<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$page_title = 'Đơn hàng của tôi - Monito';
$page_description = 'Danh sách đơn hàng tại Monito.';
$page_styles = ['shop.css'];
$account_page = 'orders';

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <div class="page-heading"><h1>Đơn hàng của tôi</h1></div>
        <p class="form-message">Đây là các đơn hàng mẫu. Đơn đặt thử không xuất hiện trong danh sách này.</p>
        <div class="account-layout">
            <?php require __DIR__ . '/../includes/partials/account-nav.php'; ?>
            <ul class="order-list">
                <?php foreach ($orders as $order_id => $order): ?>
                    <li class="shop-panel">
                        <div class="order-list__header">
                            <h2>Đơn <?= e($order['code']) ?></h2>
                            <span class="order-status order-status--<?= e($order['status']) ?>"><?= e($order_statuses[$order['status']]) ?></span>
                        </div>
                        <p class="text-muted">Ngày đặt: <?= e($order['date']) ?> • <?= e(count($order['items'])) ?> loại sản phẩm</p>
                        <div class="order-list__header">
                            <strong><?= e(format_price(order_total($order))) ?></strong>
                            <a class="text-link" href="order-detail.php?id=<?= e($order_id) ?>" aria-label="Xem chi tiết đơn <?= e($order['code']) ?>">Xem chi tiết</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
