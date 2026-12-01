<?php
$admin_nav = [
    ['key' => 'dashboard', 'label' => 'Tổng quan', 'url' => 'index.php'],
    ['key' => 'orders', 'label' => 'Đơn hàng', 'url' => 'orders.php'],
    ['key' => 'pets', 'label' => 'Thú cưng', 'url' => 'pets.php'],
    ['key' => 'products', 'label' => 'Sản phẩm', 'url' => 'products.php'],
    ['key' => 'categories', 'label' => 'Danh mục & thương hiệu', 'url' => 'categories.php'],
    ['key' => 'posts', 'label' => 'Bài viết', 'url' => 'posts.php'],
    ['key' => 'contacts', 'label' => 'Liên hệ & nhận tin', 'url' => 'contacts.php'],
    ['key' => 'users', 'label' => 'Người dùng', 'url' => 'users.php'],
];

require __DIR__ . '/head.php';
?>
<body class="admin">
<a class="skip-link" href="#noi-dung">Đến nội dung chính</a>
<aside class="admin-sidebar">
    <div class="admin-sidebar__top">
        <a class="logo" href="index.php" aria-label="Monito - Tổng quan quản trị">
            <img class="logo__wordmark" src="../assets/images/icons/logo-wordmark.svg" alt="">
            <img class="logo__tagline" src="../assets/images/icons/logo-tagline.svg" alt="">
        </a>
        <button class="admin-menu-button" type="button" data-toggle aria-expanded="false" aria-controls="menu-quan-tri">Menu</button>
    </div>
    <div class="admin-sidebar__menu" id="menu-quan-tri">
        <nav aria-label="Menu quản trị">
            <ul>
                <?php foreach ($admin_nav as $item): ?>
                    <li><a href="<?= e($item['url']) ?>"<?= $item['key'] === $admin_page ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <ul class="admin-sidebar__links">
            <li><a href="../index.php">Xem trang web</a></li>
            <li>
                <form method="post" action="../logout.php">
                    <?= csrf_field() ?>
                    <button class="admin-sidebar__logout" type="submit">Đăng xuất</button>
                </form>
            </li>
        </ul>
    </div>
</aside>
<main class="admin-main" id="noi-dung">
    <p class="admin-notice">Dữ liệu được đọc từ database. Chức năng thêm, sửa, xóa chưa hoàn thiện.</p>
