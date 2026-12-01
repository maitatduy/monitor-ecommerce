<article class="card card--link">
    <div class="card__media">
        <img src="assets/images/pets/<?= e($pet['image']) ?>" width="264" height="264" alt="<?= e($pet['alt']) ?>" loading="lazy">
    </div>
    <div class="card__body">
        <h3 class="card__title"><a href="product.php"><?= e($pet['code'] . ' - ' . $pet['name']) ?></a></h3>
        <ul class="card__meta">
            <li>Giống: <strong><?= e($pet['gender']) ?></strong></li>
            <li>Tuổi: <strong><?= e($pet['age']) ?></strong></li>
        </ul>
        <p class="card__price"><?= e(format_price($pet['price'])) ?></p>
    </div>
</article>
