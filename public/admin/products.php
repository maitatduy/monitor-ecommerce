<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/queries.php';

require_local_access();

$page_title = 'Sản phẩm';
$admin_page = 'products';
$products = get_products();

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <div>
        <h1>Sản phẩm</h1>
        <p><?= e(count($products)) ?> sản phẩm</p>
    </div>
    <a class="button button--primary button--medium" href="product-form.php">Thêm sản phẩm</a>
</div>

<section class="admin-panel" aria-label="Danh sách sản phẩm">
    <input class="input admin-search" type="search" placeholder="Tìm sản phẩm" aria-label="Tìm sản phẩm" data-table-search="products-table">
    <table class="admin-table" id="products-table">
        <thead>
            <tr>
                <th scope="col">Sản phẩm</th>
                <th scope="col">Danh mục</th>
                <th scope="col">Khối lượng</th>
                <th class="admin-table__number" scope="col">Giá</th>
                <th scope="col">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td data-label="Sản phẩm">
                        <div class="admin-item">
                            <img class="admin-thumb" src="../<?= e(image_url('products', $product['image'])) ?>" width="48" height="48" alt="" loading="lazy">
                            <strong><?= e($product['name']) ?></strong>
                        </div>
                    </td>
                    <td data-label="Danh mục"><?= e($product['category']) ?></td>
                    <td data-label="Khối lượng"><?= e($product['size'] ?? 'Không có') ?></td>
                    <td class="admin-table__number" data-label="Giá"><?= e(format_price($product['price'])) ?></td>
                    <td data-label="Thao tác">
                        <div class="admin-actions">
                            <a class="admin-link" href="product-form.php?id=<?= e($product['id']) ?>" aria-label="Sửa <?= e($product['name']) ?>">Sửa</a>
                            <button class="admin-link admin-link--danger" type="button" data-delete="<?= e($product['name']) ?>" aria-label="Xóa <?= e($product['name']) ?>">Xóa</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="admin-muted" id="products-table-empty" role="status" hidden>Không tìm thấy sản phẩm phù hợp.</p>
</section>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
