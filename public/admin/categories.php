<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/queries.php';

require_local_access();

$page_title = 'Danh mục và thương hiệu';
$admin_page = 'categories';

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <h1>Danh mục và thương hiệu</h1>
</div>

<div class="admin-columns">
    <section class="admin-panel" aria-labelledby="tieu-de-danh-muc">
        <div class="admin-panel__header">
            <h2 id="tieu-de-danh-muc">Danh mục</h2>
            <button class="button button--primary button--medium" type="button" data-dialog-open="category-dialog" data-dialog-title="Thêm danh mục">Thêm danh mục</button>
        </div>
        <ul class="admin-list">
            <?php foreach (get_categories() as $category): ?>
                <li>
                    <div class="admin-list__text">
                        <strong><?= e($category['name']) ?></strong>
                        <span><?= $category['type'] === 'pet' ? 'Thú cưng' : 'Sản phẩm' ?></span>
                    </div>
                    <div class="admin-actions">
                        <button class="admin-link" type="button" data-dialog-open="category-dialog" data-dialog-title="Sửa danh mục" data-values="<?= e(json_encode(['name' => $category['name'], 'type' => $category['type']], JSON_THROW_ON_ERROR)) ?>" aria-label="Sửa <?= e($category['name']) ?>">Sửa</button>
                        <button class="admin-link admin-link--danger" type="button" data-delete="<?= e($category['name']) ?>" aria-label="Xóa <?= e($category['name']) ?>">Xóa</button>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="admin-panel" aria-labelledby="tieu-de-thuong-hieu">
        <div class="admin-panel__header">
            <h2 id="tieu-de-thuong-hieu">Thương hiệu</h2>
            <button class="button button--primary button--medium" type="button" data-dialog-open="brand-dialog" data-dialog-title="Thêm thương hiệu">Thêm thương hiệu</button>
        </div>
        <ul class="admin-list">
            <?php foreach (get_brands() as $brand): ?>
                <li>
                    <img class="admin-thumb admin-thumb--contain" src="../assets/images/brands/<?= e($brand['image']) ?>" width="48" height="48" alt="">
                    <div class="admin-list__text"><strong><?= e($brand['name']) ?></strong></div>
                    <div class="admin-actions">
                        <button class="admin-link" type="button" data-dialog-open="brand-dialog" data-dialog-title="Sửa thương hiệu" data-values="<?= e(json_encode(['name' => $brand['name']], JSON_THROW_ON_ERROR)) ?>" aria-label="Sửa <?= e($brand['name']) ?>">Sửa</button>
                        <button class="admin-link admin-link--danger" type="button" data-delete="<?= e($brand['name']) ?>" aria-label="Xóa <?= e($brand['name']) ?>">Xóa</button>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

<dialog class="admin-dialog" id="category-dialog" aria-labelledby="tieu-de-form-danh-muc">
    <form method="post" data-demo-form>
        <h2 id="tieu-de-form-danh-muc" data-dialog-title>Thêm danh mục</h2>
        <div class="field">
            <label for="category-name">Tên danh mục</label>
            <input class="input" id="category-name" name="name" maxlength="100" required>
        </div>
        <div class="field">
            <label for="category-type">Loại</label>
            <select class="input" id="category-type" name="type" required>
                <option value="pet">Thú cưng</option>
                <option value="product">Sản phẩm</option>
            </select>
        </div>
        <p class="form-message" role="status" hidden>Chức năng lưu đang được phát triển. Dữ liệu chưa được lưu.</p>
        <div class="admin-form__actions">
            <button class="button button--outline button--medium" type="button" data-dialog-close>Hủy</button>
            <button class="button button--primary button--medium" type="submit">Lưu</button>
        </div>
    </form>
</dialog>

<dialog class="admin-dialog" id="brand-dialog" aria-labelledby="tieu-de-form-thuong-hieu">
    <form method="post" enctype="multipart/form-data" data-demo-form>
        <h2 id="tieu-de-form-thuong-hieu" data-dialog-title>Thêm thương hiệu</h2>
        <div class="field">
            <label for="brand-name">Tên thương hiệu</label>
            <input class="input" id="brand-name" name="name" maxlength="100" required>
        </div>
        <div class="field">
            <label for="brand-logo">Logo</label>
            <input id="brand-logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp">
        </div>
        <p class="form-message" role="status" hidden>Chức năng lưu đang được phát triển. Dữ liệu chưa được lưu.</p>
        <div class="admin-form__actions">
            <button class="button button--outline button--medium" type="button" data-dialog-close>Hủy</button>
            <button class="button button--primary button--medium" type="submit">Lưu</button>
        </div>
    </form>
</dialog>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
