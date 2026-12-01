<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Giới thiệu - Monito';
$page_description = 'Tìm hiểu về Monito.';
$page_styles = ['shop.css'];
$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Giới thiệu', 'url' => null],
];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>
        <section class="about-intro">
            <div>
                <h1>Thêm bạn mới, thêm ngàn niềm vui!</h1>
                <p>Monito giúp bạn tìm người bạn bốn chân phù hợp, cùng thức ăn, đồ chơi và phụ kiện cho thú cưng.</p>
                <a class="button button--primary" href="category.php">Xem thú cưng</a>
            </div>
            <img src="assets/images/hero/woman-corgi.webp" width="1040" height="693" alt="Cô gái vui vẻ bế chú chó Corgi">
        </section>

        <section class="about-section" aria-labelledby="monito-co-gi">
            <h2 id="monito-co-gi">Bạn có thể làm gì tại Monito?</h2>
            <ul class="feature-list">
                <li class="shop-panel">
                    <h3>Tìm thú cưng</h3>
                    <p>Xem thông tin của từng bé và liên hệ khi bạn cần tư vấn.</p>
                    <a class="text-link" href="category.php">Xem thú cưng</a>
                </li>
                <li class="shop-panel">
                    <h3>Chọn sản phẩm</h3>
                    <p>Tìm thức ăn, đồ chơi và trang phục cho thú cưng.</p>
                    <a class="text-link" href="products.php">Xem sản phẩm</a>
                </li>
                <li class="shop-panel">
                    <h3>Đọc kiến thức</h3>
                    <p>Tìm hiểu thêm về đặc điểm và cách chăm sóc thú cưng.</p>
                    <a class="text-link" href="blog.php">Đọc bài viết</a>
                </li>
            </ul>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
