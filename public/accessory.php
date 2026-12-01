<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$id = get_id();

if ($id === null || !array_key_exists($id, $products)) {
    show_not_found('Sản phẩm này không tồn tại hoặc đã ngừng bán.');
}

$detail = $products[$id];
$page_title = $detail['name'] . ' - Monito';
$page_description = 'Thông tin chi tiết về ' . $detail['name'] . '.';
$page_styles = ['shop.css'];
$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Sản phẩm', 'url' => 'products.php'],
    ['label' => $detail['name'], 'url' => null],
];

$related_products = $products;
unset($related_products[$id]);
$related_products = array_slice($related_products, 0, 4, true);

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>

        <article class="accessory">
            <div class="accessory__image">
                <img src="assets/images/products/<?= e($detail['image']) ?>" width="560" height="560" alt="<?= e($detail['alt']) ?>" style="--image-scale: <?= e($detail['image_scale']) ?>">
            </div>
            <div class="accessory__info">
                <p class="text-muted"><?= e($detail['category']) ?></p>
                <h1><?= e($detail['name']) ?></h1>
                <p class="accessory__price"><?= e(format_price($detail['price'])) ?></p>
                <?php if ($detail['size'] !== null): ?>
                    <p>Khối lượng: <strong><?= e($detail['size']) ?></strong></p>
                <?php endif; ?>
                <p class="card__gift">
                    <img src="assets/images/icons/gift.svg" alt="">
                    <span><?= e($detail['gift']) ?></span>
                </p>
                <div class="accessory__buy">
                    <div class="field">
                        <label for="quantity">Số lượng</label>
                        <input class="input quantity-input" id="quantity" type="number" value="1" min="1" max="99" step="1" required>
                    </div>
                    <button class="button button--primary" type="button" data-add-to-cart="<?= e($id) ?>" data-quantity-input="quantity">Thêm vào giỏ</button>
                </div>
                <a class="text-link" href="policy.php?page=returns">Xem chính sách đổi trả</a>
            </div>
        </article>

        <section class="section" aria-labelledby="san-pham-khac">
            <div class="section__header">
                <h2 class="section__title" id="san-pham-khac">Sản phẩm khác</h2>
            </div>
            <div class="card-grid">
                <?php foreach ($related_products as $product_id => $product): ?>
                    <?php require __DIR__ . '/../includes/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
