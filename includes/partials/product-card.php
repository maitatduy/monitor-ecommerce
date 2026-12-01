<article class="card card--link">
    <div class="card__media">
        <img src="assets/images/products/<?= e($product['image']) ?>" width="264" height="264" alt="<?= e($product['alt']) ?>" loading="lazy" style="--image-scale: <?= e($product['image_scale']) ?>">
    </div>
    <div class="card__body">
        <h3 class="card__title"><a href="accessory.php?id=<?= e($product_id) ?>"><?= e($product['name']) ?></a></h3>
        <ul class="card__meta">
            <li>Loại: <strong><?= e($product['category']) ?></strong></li>
            <?php if ($product['size'] !== null): ?>
                <li>Khối lượng: <strong><?= e($product['size']) ?></strong></li>
            <?php endif; ?>
        </ul>
        <p class="card__price"><?= e(format_price($product['price'])) ?></p>
        <p class="card__gift">
            <img src="assets/images/icons/gift.svg" alt="">
            <span><?= e($product['gift']) ?></span>
        </p>
        <button class="button button--outline button--medium card__cart-button" type="button" data-add-to-cart="<?= e($product_id) ?>">Thêm vào giỏ</button>
    </div>
</article>
