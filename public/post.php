<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/queries.php';

$id = require_id();
$article = get_published_post($id) ?? show_not_found('Bài viết này không tồn tại hoặc chưa được đăng.');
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
            <p class="text-muted">Ngày đăng: <?= e(format_date($article['created_at'])) ?></p>
            <img class="article__image" src="<?= e(image_url('blog', $article['image'])) ?>" width="800" height="533" alt="">
            <?php foreach (explode("\n\n", $article['content']) as $paragraph): ?>
                <p><?= e($paragraph) ?></p>
            <?php endforeach; ?>
            <a class="text-link" href="blog.php">Xem các bài viết khác</a>
        </article>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
