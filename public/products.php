<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$page_title = 'Sản phẩm - Monito';
$page_description = 'Thức ăn, đồ chơi và phụ kiện cho thú cưng.';
$page_styles = ['shop.css'];
$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Sản phẩm', 'url' => null],
];

$keyword = get_text('q');
$selected_category = get_text('category');
$sort = get_text('sort');

$filtered_products = array_filter(
    $products,
    fn (array $product): bool => ($keyword === '' || mb_stripos($product['name'], $keyword, 0, 'UTF-8') !== false)
        && ($selected_category === '' || $product['category'] === $selected_category)
);

if ($sort === 'price_asc') {
    uasort($filtered_products, fn (array $a, array $b): int => $a['price'] <=> $b['price']);
} elseif ($sort === 'price_desc') {
    uasort($filtered_products, fn (array $a, array $b): int => $b['price'] <=> $a['price']);
}

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>
        <div class="page-heading">
            <h1>Sản phẩm cho thú cưng</h1>
            <p><?= e(count($filtered_products)) ?> sản phẩm</p>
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
                        <?php if ($category['type'] === 'product'): ?>
                            <option value="<?= e($category['name']) ?>"<?= $category['name'] === $selected_category ? ' selected' : '' ?>><?= e($category['name']) ?></option>
                        <?php endif; ?>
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

        <?php if ($filtered_products !== []): ?>
            <h2 class="visually-hidden">Danh sách sản phẩm</h2>
            <div class="card-grid">
                <?php foreach ($filtered_products as $product_id => $product): ?>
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
