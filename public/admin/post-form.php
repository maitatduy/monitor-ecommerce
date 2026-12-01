<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/admin/data.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false) {
    http_response_code(400);
    exit('Mã bài viết không hợp lệ.');
}

if ($id !== null && !array_key_exists($id, $posts)) {
    http_response_code(404);
    exit('Không tìm thấy bài viết.');
}

$is_edit = $id !== null;
$post = $is_edit ? $posts[$id] : ['title' => '', 'excerpt' => '', 'content' => '', 'status' => 'draft'];
$page_title = $is_edit ? 'Sửa bài viết' : 'Thêm bài viết';
$admin_page = 'posts';

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <h1><?= e($page_title) ?></h1>
    <a class="admin-link" href="posts.php">Quay lại danh sách</a>
</div>

<form class="admin-panel admin-form" method="post" enctype="multipart/form-data" data-demo-form>
    <div class="field">
        <label for="post-title">Tiêu đề</label>
        <input class="input" id="post-title" name="title" value="<?= e($post['title']) ?>" maxlength="200" required>
    </div>
    <div class="field">
        <label for="post-excerpt">Mô tả ngắn</label>
        <textarea class="input" id="post-excerpt" name="excerpt" maxlength="500" required><?= e($post['excerpt']) ?></textarea>
    </div>
    <div class="field">
        <label for="post-content">Nội dung</label>
        <textarea class="input admin-form__content" id="post-content" name="content" required><?= e($post['content']) ?></textarea>
    </div>
    <div class="field">
        <label for="post-image">Ảnh đại diện</label>
        <div class="admin-image-field">
            <img src="../assets/images/placeholder.svg" width="120" height="120" alt="Ảnh xem trước" id="post-image-preview">
            <input id="post-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input="post-image-preview">
        </div>
    </div>
    <div class="field">
        <label for="post-status">Trạng thái</label>
        <select class="input" id="post-status" name="status">
            <option value="draft"<?= $post['status'] === 'draft' ? ' selected' : '' ?>>Bản nháp</option>
            <option value="published"<?= $post['status'] === 'published' ? ' selected' : '' ?>>Đã đăng</option>
        </select>
    </div>
    <p class="form-message" role="status" hidden>Chức năng lưu đang được phát triển. Dữ liệu chưa được lưu.</p>
    <div class="admin-form__actions">
        <a class="button button--outline button--medium" href="posts.php">Hủy</a>
        <button class="button button--primary button--medium" type="submit">Lưu</button>
    </div>
</form>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
