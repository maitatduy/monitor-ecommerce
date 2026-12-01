<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/queries.php';

require_local_access();

$page_title = 'Người dùng';
$admin_page = 'users';
$users = fetch_all('SELECT id, full_name, email, role, created_at FROM users ORDER BY created_at DESC, id DESC');

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <div>
        <h1>Người dùng</h1>
        <p><?= e(count($users)) ?> tài khoản</p>
    </div>
</div>

<section class="admin-panel" aria-label="Danh sách người dùng">
    <input class="input admin-search" type="search" placeholder="Tìm người dùng" aria-label="Tìm người dùng" data-table-search="users-table">
    <table class="admin-table" id="users-table">
        <thead>
            <tr>
                <th scope="col">Họ và tên</th>
                <th scope="col">Email</th>
                <th scope="col">Vai trò</th>
                <th scope="col">Ngày tạo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td data-label="Họ và tên"><strong><?= e($user['full_name']) ?></strong></td>
                    <td data-label="Email"><?= e($user['email']) ?></td>
                    <td data-label="Vai trò"><?= $user['role'] === 'admin' ? 'Quản trị viên' : 'Khách hàng' ?></td>
                    <td data-label="Ngày tạo"><?= e(format_date($user['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="admin-muted" id="users-table-empty" role="status" hidden>Không tìm thấy người dùng phù hợp.</p>
</section>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
