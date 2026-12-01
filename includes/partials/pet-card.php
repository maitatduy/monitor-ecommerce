<article class="card card--link">
    <div class="card__media">
        <img src="<?= e(image_url('pets', $pet['image'])) ?>" width="264" height="264" alt="<?= e($pet['image_alt']) ?>" loading="lazy">
    </div>
    <div class="card__body">
        <h3 class="card__title"><a href="product.php?id=<?= e($pet['id']) ?>"><?= e($pet['code'] . ' - ' . $pet['name']) ?></a></h3>
        <ul class="card__meta">
            <li>Giống: <strong><?= e(PET_GENDERS[$pet['gender']]) ?></strong></li>
            <li>Tuổi: <strong><?= e($pet['age']) ?></strong></li>
        </ul>
        <p class="card__price"><?= e(format_price($pet['price'])) ?></p>
    </div>
</article>
