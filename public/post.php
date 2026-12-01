<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$id = get_id();

if ($id === null || !array_key_exists($id, $posts) || $posts[$id]['status'] !== 'published') {
    show_not_found('Bài viết này không tồn tại hoặc chưa được đăng.');
}

$article = $posts[$id];
$page_title = $article['title'] . ' - Monito';
$page_description = $article['excerpt'];
$page_styles = ['shop.css'];
$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Kiến thức', 'url' => 'blog.php'],
    ['label' => $article['title'], 'url' => null],
];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>
        <article class="article">
            <p class="post-card__label">Kiến thức thú cưng</p>
            <h1><?= e($article['title']) ?></h1>
            <p class="text-muted">Ngày đăng: <?= e($article['date']) ?></p>
            <img class="article__image" src="<?= e($article['image'] ?? 'assets/images/placeholder.svg') ?>" width="800" height="533" alt="">
            <?php foreach (explode("\n\n", $article['content']) as $paragraph): ?>
                <p><?= e($paragraph) ?></p>
            <?php endforeach; ?>
            <a class="text-link" href="blog.php">Xem các bài viết khác</a>
        </article>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
