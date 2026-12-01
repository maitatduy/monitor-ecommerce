<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/admin/data.php';

$page_title = 'Tổng quan';
$admin_page = 'dashboard';
$new_contacts = array_filter($contacts, fn (array $contact): bool => $contact['status'] === 'new');

$pending_orders = array_filter($orders, fn (array $order): bool => $order['status'] === 'pending');

$stats = [
    ['label' => 'Đơn chờ xác nhận', 'value' => count($pending_orders), 'url' => 'orders.php'],
    ['label' => 'Thú cưng', 'value' => count($pets), 'url' => 'pets.php'],
    ['label' => 'Sản phẩm', 'value' => count($products), 'url' => 'products.php'],
    ['label' => 'Liên hệ mới', 'value' => count($new_contacts), 'url' => 'contacts.php'],
];

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <div>
        <h1>Tổng quan</h1>
        <p>Thông tin chính của cửa hàng.</p>
    </div>
</div>

<ul class="admin-stats">
    <?php foreach ($stats as $stat): ?>
        <li><a href="<?= e($stat['url']) ?>"><?= e($stat['label']) ?> <strong><?= e($stat['value']) ?></strong></a></li>
    <?php endforeach; ?>
</ul>

<div class="admin-columns">
    <section class="admin-panel" aria-labelledby="thu-cung-moi">
        <div class="admin-panel__header">
            <h2 id="thu-cung-moi">Thú cưng mới thêm</h2>
            <a class="admin-link" href="pets.php">Xem tất cả</a>
        </div>
        <ul class="admin-list">
            <?php foreach (array_slice($pets, 0, 4) as $pet): ?>
                <li>
                    <img class="admin-thumb" src="../assets/images/pets/<?= e($pet['image']) ?>" width="48" height="48" alt="">
                    <div class="admin-list__text">
                        <strong><?= e($pet['name']) ?></strong>
                        <span><?= e($pet['code']) ?></span>
                    </div>
                    <span><?= e(format_price($pet['price'])) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="admin-panel" aria-labelledby="lien-he-moi">
        <div class="admin-panel__header">
            <h2 id="lien-he-moi">Liên hệ mới</h2>
            <a class="admin-link" href="contacts.php">Xem tất cả</a>
        </div>
        <ul class="admin-list">
            <?php foreach ($new_contacts as $contact): ?>
                <li>
                    <div class="admin-list__text">
                        <strong><?= e($contact['subject']) ?></strong>
                        <span><?= e($contact['name']) ?></span>
                    </div>
                    <span class="admin-muted"><?= e($contact['date']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
