<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/queries.php';

require_local_access();

$is_edit = filter_has_var(INPUT_GET, 'id');
$id = get_number('id');

if ($is_edit && $id === null) {
    http_response_code(400);
    exit('Mã sản phẩm không hợp lệ.');
}

$product = $is_edit ? get_product($id) : ['name' => '', 'category_id' => null, 'brand_id' => null, 'size' => '', 'price' => '', 'gift' => '', 'image' => null];

if ($product === null) {
    http_response_code(404);
    exit('Không tìm thấy sản phẩm.');
}

$page_title = $is_edit ? 'Sửa sản phẩm' : 'Thêm sản phẩm';
$admin_page = 'products';
$image_url = '../' . image_url('products', $product['image']);
$product_categories = get_categories('product');

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <h1><?= e($page_title) ?></h1>
    <a class="admin-link" href="products.php">Quay lại danh sách</a>
</div>

<form class="admin-panel admin-form" method="post" enctype="multipart/form-data" data-demo-form>
    <div class="admin-form__grid">
        <div class="field admin-form__full">
            <label for="product-name">Tên sản phẩm</label>
            <input class="input" id="product-name" name="name" value="<?= e($product['name']) ?>" maxlength="200" required>
        </div>
        <div class="field">
            <label for="product-category">Danh mục</label>
            <select class="input" id="product-category" name="category_id" required>
                <option value="">Chọn danh mục</option>
                <?php foreach ($product_categories as $category): ?>
                    <option value="<?= e($category['id']) ?>"<?= $category['id'] === $product['category_id'] ? ' selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="product-brand">Thương hiệu</label>
            <select class="input" id="product-brand" name="brand_id">
                <option value="">Không chọn</option>
                <?php foreach (get_brands() as $brand): ?>
                    <option value="<?= e($brand['id']) ?>"<?= $brand['id'] === $product['brand_id'] ? ' selected' : '' ?>><?= e($brand['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="product-size">Khối lượng</label>
            <input class="input" id="product-size" name="size" value="<?= e($product['size']) ?>" placeholder="Ví dụ: 385g">
        </div>
        <div class="field">
            <label for="product-price">Giá (VND)</label>
            <input class="input" id="product-price" name="price" type="number" min="0" step="1" value="<?= e($product['price']) ?>" required>
        </div>
        <div class="field admin-form__full">
            <label for="product-gift">Quà tặng kèm</label>
            <input class="input" id="product-gift" name="gift" value="<?= e($product['gift']) ?>">
        </div>
        <div class="field admin-form__full">
            <label for="product-image">Ảnh</label>
            <div class="admin-image-field">
                <img src="<?= e($image_url) ?>" width="120" height="120" alt="Ảnh xem trước" id="product-image-preview">
                <input id="product-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input="product-image-preview">
            </div>
        </div>
    </div>
    <p class="form-message" role="status" hidden>Chức năng lưu đang được phát triển. Dữ liệu chưa được lưu.</p>
    <div class="admin-form__actions">
        <a class="button button--outline button--medium" href="products.php">Hủy</a>
        <button class="button button--primary button--medium" type="submit">Lưu</button>
    </div>
</form>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>
