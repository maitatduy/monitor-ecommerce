<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/queries.php';

require_local_access();

$page_title = 'Liên hệ và nhận tin';
$admin_page = 'contacts';
$contacts = fetch_all('SELECT * FROM contacts ORDER BY created_at DESC, id DESC');
$subscribers = fetch_all('SELECT * FROM subscribers ORDER BY created_at DESC, id DESC');

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <h1>Liên hệ và nhận tin</h1>
</div>

<section class="admin-panel" aria-labelledby="tieu-de-lien-he">
    <h2 id="tieu-de-lien-he">Liên hệ</h2>
    <input class="input admin-search" type="search" placeholder="Tìm liên hệ" aria-label="Tìm liên hệ" data-table-search="contacts-table">
    <table class="admin-table" id="contacts-table">
        <thead>
            <tr>
                <th scope="col">Người gửi</th>
                <th scope="col">Nội dung</th>
                <th scope="col">Trạng thái</th>
                <th scope="col">Ngày gửi</th>
                <th scope="col">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
                <tr>
                    <td data-label="Người gửi">
                        <div>
                            <strong><?= e($contact['full_name']) ?></strong>
                            <p class="admin-muted"><?= e($contact['email']) ?></p>
                        </div>
                    </td>
                    <td data-label="Nội dung">
                        <details class="admin-message">
                            <summary><?= e($contact['subject']) ?></summary>
                            <p><?= e($contact['message']) ?></p>
                        </details>
                    </td>
                    <td data-label="Trạng thái">
                        <?php if ($contact['status'] === 'new'): ?>
                            <span class="admin-status admin-status--new">Mới</span>
                        <?php else: ?>
                            <span class="admin-status admin-status--active">Đã trả lời</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Ngày gửi"><?= e(format_date($contact['created_at'])) ?></td>
                    <td data-label="Thao tác">
                        <div class="admin-actions">
                            <button class="admin-link admin-link--danger" type="button" data-delete="Liên hệ của <?= e($contact['full_name']) ?>" aria-label="Xóa liên hệ của <?= e($contact['full_name']) ?>">Xóa</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="admin-muted" id="contacts-table-empty" role="status" hidden>Không tìm thấy liên hệ phù hợp.</p>
</section>

<section class="admin-panel" id="nhan-tin" aria-labelledby="tieu-de-nhan-tin">
    <h2 id="tieu-de-nhan-tin">Email nhận tin</h2>
    <ul class="admin-list">
        <?php foreach ($subscribers as $subscriber): ?>
            <li>
                <div class="admin-list__text">
                    <strong><?= e($subscriber['email']) ?></strong>
                    <span>Đăng ký ngày <?= e(format_date($subscriber['created_at'])) ?></span>
                </div>
                <button class="admin-link admin-link--danger" type="button" data-delete="<?= e($subscriber['email']) ?>" aria-label="Xóa <?= e($subscriber['email']) ?>">Xóa</button>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
