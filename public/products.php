<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/queries.php';

$page_title = 'Sản phẩm - Monito';
$page_description = 'Thức ăn, đồ chơi và phụ kiện cho thú cưng.';
$page_styles = ['shop.css'];
$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Sản phẩm', 'url' => null],
];

$keyword = get_text('q');
$selected_category = get_number('category');
$sort = get_text('sort');
$sort = array_key_exists($sort, PRICE_SORTS) ? $sort : '';
$products = get_products($keyword, $selected_category, $sort);
$categories = get_categories('product');

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>
        <div class="page-heading">
            <h1>Sản phẩm cho thú cưng</h1>
            <p><?= e(count($products)) ?> sản phẩm</p>
        </div>

        <form class="product-filter" method="get">
            <div class="field">
                <label for="product-search">Tìm sản phẩm</label>
                <input class="input" id="product-search" name="q" type="search" value="<?= e($keyword) ?>" placeholder="Nhập tên sản phẩm">
            </div>
            <div class="field">
                <label for="product-category">Danh mục</label>
                <select class="input" id="product-category" name="category">
                    <option value="">Tất cả</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e($category['id']) ?>"<?= $category['id'] === $selected_category ? ' selected' : '' ?>><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="product-sort">Sắp xếp</label>
                <select class="input" id="product-sort" name="sort">
                    <option value="">Mặc định</option>
                    <option value="price_asc"<?= $sort === 'price_asc' ? ' selected' : '' ?>>Giá thấp đến cao</option>
                    <option value="price_desc"<?= $sort === 'price_desc' ? ' selected' : '' ?>>Giá cao đến thấp</option>
                </select>
            </div>
            <button class="button button--primary" type="submit">Áp dụng</button>
        </form>

        <?php if ($products !== []): ?>
            <h2 class="visually-hidden">Danh sách sản phẩm</h2>
            <div class="card-grid">
                <?php foreach ($products as $product): ?>
                    <?php require __DIR__ . '/../includes/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>Không có sản phẩm phù hợp</h2>
                <p>Bạn thử từ khóa hoặc danh mục khác nhé.</p>
                <a class="button button--outline" href="products.php">Xóa bộ lọc</a>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
