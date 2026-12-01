<nav class="account-nav" aria-label="Tài khoản">
    <a href="account.php"<?= $account_page === 'account' ? ' aria-current="page"' : '' ?>>Thông tin cá nhân</a>
    <a href="orders.php"<?= $account_page === 'orders' ? ' aria-current="page"' : '' ?>>Đơn hàng của tôi</a>
    <?php if ($user['role'] === 'admin'): ?>
        <a href="admin/index.php">Trang quản trị</a>
    <?php endif; ?>
</nav>
