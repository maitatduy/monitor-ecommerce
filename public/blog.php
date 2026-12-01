<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/queries.php';

$page_title = 'Kiến thức thú cưng - Monito';
$page_description = 'Các bài viết về đặc điểm và cách chăm sóc thú cưng.';
$page_styles = ['shop.css'];
$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Kiến thức', 'url' => null],
];
$posts = get_published_posts();

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>
        <div class="page-heading">
            <h1>Kiến thức thú cưng</h1>
            <p>Những bài viết hữu ích cho bạn và thú cưng.</p>
        </div>
        <h2 class="visually-hidden">Danh sách bài viết</h2>
        <div class="post-grid">
            <?php foreach ($posts as $post): ?>
                <?php require __DIR__ . '/../includes/partials/post-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
