<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/queries.php';

require_local_access();

$page_title = 'Đơn hàng';
$admin_page = 'orders';
$orders = get_orders();

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <div>
        <h1>Đơn hàng</h1>
        <p><?= e(count($orders)) ?> đơn hàng</p>
    </div>
</div>

<section class="admin-panel" aria-label="Danh sách đơn hàng">
    <input class="input admin-search" type="search" placeholder="Tìm đơn hàng" aria-label="Tìm đơn hàng" data-table-search="orders-table">
    <table class="admin-table" id="orders-table">
        <thead>
            <tr>
                <th scope="col">Mã đơn</th>
                <th scope="col">Khách hàng</th>
                <th scope="col">Ngày đặt</th>
                <th scope="col">Trạng thái</th>
                <th class="admin-table__number" scope="col">Tạm tính</th>
                <th scope="col">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td data-label="Mã đơn"><strong><?= e($order['code']) ?></strong></td>
                    <td data-label="Khách hàng"><?= e($order['customer_name']) ?></td>
                    <td data-label="Ngày đặt"><?= e(format_date($order['created_at'])) ?></td>
                    <td data-label="Trạng thái"><span class="order-status order-status--<?= e($order['status']) ?>"><?= e(ORDER_STATUSES[$order['status']]) ?></span></td>
                    <td class="admin-table__number" data-label="Tạm tính"><?= e(format_price($order['total'])) ?></td>
                    <td data-label="Thao tác"><a class="admin-link" href="order-detail.php?id=<?= e($order['id']) ?>" aria-label="Xem đơn <?= e($order['code']) ?>">Xem</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="admin-muted" id="orders-table-empty" role="status" hidden>Không tìm thấy đơn hàng phù hợp.</p>
</section>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
