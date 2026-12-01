<article class="card card--link post-card">
    <img class="post-card__image" src="<?= e($post['image'] ?? 'assets/images/placeholder.svg') ?>" width="364" height="240" alt="" loading="lazy">
    <div class="post-card__body">
        <p class="post-card__label">Kiến thức thú cưng</p>
        <h3 class="card__title"><a href="post.php?id=<?= e($post_id) ?>"><?= e($post['title']) ?></a></h3>
        <p class="post-card__excerpt"><?= e($post['excerpt']) ?></p>
    </div>
</article>
