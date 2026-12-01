<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/admin/data.php';

$id = get_id();

if ($id === null || !array_key_exists($id, $orders)) {
    http_response_code(404);
    exit('Không tìm thấy đơn hàng.');
}

$order = $orders[$id];
$page_title = 'Đơn ' . $order['code'];
$admin_page = 'orders';
$asset_base = '../';

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <h1>Đơn <?= e($order['code']) ?></h1>
    <a class="admin-link" href="orders.php">Quay lại danh sách</a>
</div>

<div class="admin-columns">
    <section class="admin-panel" aria-labelledby="san-pham-trong-don">
        <h2 id="san-pham-trong-don">Sản phẩm</h2>
        <?php require __DIR__ . '/../../includes/partials/order-items.php'; ?>
    </section>

    <div class="admin-form">
        <section class="admin-panel" aria-labelledby="thong-tin-khach-hang">
            <h2 id="thong-tin-khach-hang">Khách hàng</h2>
            <dl class="info-list">
                <div><dt>Ngày đặt</dt><dd><?= e($order['date']) ?></dd></div>
                <div><dt>Họ và tên</dt><dd><?= e($order['customer']) ?></dd></div>
                <div><dt>Email</dt><dd><?= e($order['email']) ?></dd></div>
                <div><dt>Số điện thoại</dt><dd><?= e($order['phone']) ?></dd></div>
                <div><dt>Địa chỉ</dt><dd><?= e($order['address']) ?></dd></div>
                <div><dt>Thanh toán</dt><dd><?= e($payment_methods[$order['payment']]) ?></dd></div>
                <?php if ($order['note'] !== ''): ?>
                    <div><dt>Ghi chú</dt><dd><?= e($order['note']) ?></dd></div>
                <?php endif; ?>
            </dl>
        </section>

        <form class="admin-panel admin-form" method="post" data-demo-form>
            <div class="field">
                <label for="order-status">Trạng thái đơn hàng</label>
                <select class="input" id="order-status" name="status">
                    <?php foreach ($order_statuses as $value => $label): ?>
                        <option value="<?= e($value) ?>"<?= $value === $order['status'] ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <p class="form-message" role="status" hidden>Chức năng cập nhật đang được phát triển. Trạng thái chưa được lưu.</p>
            <button class="button button--primary button--medium" type="submit">Cập nhật</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
