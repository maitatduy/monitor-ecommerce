<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/queries.php';

require_local_access();

$page_title = 'Bài viết';
$admin_page = 'posts';
$posts = fetch_all('SELECT * FROM posts ORDER BY created_at DESC, id DESC');

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <div>
        <h1>Bài viết</h1>
        <p>Nội dung cho phần Kiến thức thú cưng.</p>
    </div>
    <a class="button button--primary button--medium" href="post-form.php">Thêm bài viết</a>
</div>

<section class="admin-panel" aria-label="Danh sách bài viết">
    <input class="input admin-search" type="search" placeholder="Tìm bài viết" aria-label="Tìm bài viết" data-table-search="posts-table">
    <table class="admin-table" id="posts-table">
        <thead>
            <tr>
                <th scope="col">Tiêu đề</th>
                <th scope="col">Trạng thái</th>
                <th scope="col">Ngày tạo</th>
                <th scope="col">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $post): ?>
                <tr>
                    <td data-label="Tiêu đề"><strong><?= e($post['title']) ?></strong></td>
                    <td data-label="Trạng thái">
                        <?php if ($post['status'] === 'published'): ?>
                            <span class="admin-status admin-status--active">Đã đăng</span>
                        <?php else: ?>
                            <span class="admin-status">Bản nháp</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Ngày tạo"><?= e(format_date($post['created_at'])) ?></td>
                    <td data-label="Thao tác">
                        <div class="admin-actions">
                            <a class="admin-link" href="post-form.php?id=<?= e($post['id']) ?>" aria-label="Sửa <?= e($post['title']) ?>">Sửa</a>
                            <button class="admin-link admin-link--danger" type="button" data-delete="<?= e($post['title']) ?>" aria-label="Xóa <?= e($post['title']) ?>">Xóa</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="admin-muted" id="posts-table-empty" role="status" hidden>Không tìm thấy bài viết phù hợp.</p>
</section>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
