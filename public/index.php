<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$page_title = 'Monito - Thú cưng và phụ kiện';
$page_description = 'Monito có nhiều thú cưng đáng yêu cùng thức ăn, đồ chơi và phụ kiện.';
$page_styles = ['shop.css'];
$published_posts = array_filter($posts, fn (array $post): bool => $post['status'] === 'published');

require __DIR__ . '/../includes/partials/header.php';
?>
<main id="noi-dung">
    <section class="hero">
        <div class="hero__art" aria-hidden="true">
            <span class="shape hero__shape-navy"></span>
            <span class="shape hero__shape-main"></span>
            <span class="shape hero__shape-bottom"></span>
            <span class="shape hero__shape-top"></span>
            <span class="shape hero__shape-title"></span>
            <span class="shape hero__dot-1"></span>
            <span class="shape hero__dot-2"></span>
            <span class="shape hero__dot-3"></span>
        </div>
        <picture class="hero__image">
            <source media="(min-width: 1024px)" srcset="assets/images/hero/woman-corgi.webp">
            <img src="assets/images/hero/puppies.webp" alt="Những chú chó đáng yêu tại Monito" fetchpriority="high">
        </picture>
        <div class="container hero__content">
            <h1 class="hero__title">Thêm bạn mới <span>Thêm ngàn niềm vui!</span></h1>
            <p class="hero__text">Thú cưng là người bạn luôn mang đến niềm vui mỗi ngày. Monito có hơn 200 thú cưng để bạn lựa chọn!</p>
            <div class="button-group">
                <a class="button button--outline" href="about.php">
                    Giới thiệu
                    <img src="assets/images/icons/play-circle.svg" width="24" height="24" alt="">
                </a>
                <a class="button button--primary" href="#thu-cung">Khám phá ngay</a>
            </div>
        </div>
    </section>

    <section class="section container" id="thu-cung" aria-labelledby="tieu-de-thu-cung">
        <div class="section__header">
            <div>
                <p class="section__label">Có gì mới?</p>
                <h2 class="section__title" id="tieu-de-thu-cung">Gặp gỡ các bé thú cưng</h2>
            </div>
            <a class="button button--outline button--medium section__more" href="category.php">
                Xem thêm
                <img src="assets/images/icons/chevron-right.svg" width="20" height="20" alt="">
            </a>
        </div>
        <div class="card-grid">
            <?php foreach ($pets as $pet): ?>
                <?php require __DIR__ . '/../includes/partials/pet-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="banner container" aria-labelledby="tieu-de-banner">
        <div class="banner__inner">
            <span class="shape banner__shape-cream" aria-hidden="true"></span>
            <span class="shape banner__shape-navy" aria-hidden="true"></span>
            <img class="banner__image" src="assets/images/hero/woman-bulldog.webp" alt="Cô gái bế và hôn chú chó Bulldog Pháp" loading="lazy">
            <div class="banner__content">
                <h2 class="banner__title" id="tieu-de-banner">Thêm bạn mới <span>Thêm ngàn niềm vui!</span></h2>
                <p class="banner__text">Thú cưng là người bạn luôn mang đến niềm vui mỗi ngày. Monito có hơn 200 thú cưng để bạn lựa chọn!</p>
                <div class="button-group">
                    <a class="button button--outline" href="about.php">
                        Giới thiệu
                        <img src="assets/images/icons/play-circle.svg" width="24" height="24" alt="">
                    </a>
                    <a class="button button--primary" href="#thu-cung">Khám phá ngay</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--wide-only container" id="san-pham" aria-labelledby="tieu-de-san-pham">
        <div class="section__header">
            <div>
                <p class="section__label">Chưa biết chọn gì cho thú cưng?</p>
                <h2 class="section__title" id="tieu-de-san-pham">Sản phẩm của chúng tôi</h2>
            </div>
            <a class="button button--outline button--medium section__more" href="products.php">
                Xem thêm
                <img src="assets/images/icons/chevron-right.svg" width="20" height="20" alt="">
            </a>
        </div>
        <div class="card-grid">
            <?php foreach ($products as $product_id => $product): ?>
                <?php require __DIR__ . '/../includes/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="brands section--wide-only container" aria-labelledby="tieu-de-thuong-hieu">
        <div class="brands__header">
            <h2 class="brands__title" id="tieu-de-thuong-hieu"><span>Tự hào đồng hành cùng</span> Các thương hiệu</h2>
            <button class="button button--outline button--medium" type="button" disabled>
                Xem tất cả thương hiệu
                <img src="assets/images/icons/chevron-right.svg" width="20" height="20" alt="">
            </button>
        </div>
        <ul class="brands__list">
            <?php foreach ($brands as $brand): ?>
                <li>
                    <img src="assets/images/brands/<?= e($brand['image']) ?>" width="<?= e($brand['width']) ?>" height="<?= e($brand['height']) ?>" alt="<?= e($brand['name']) ?>" loading="lazy">
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="section container" aria-labelledby="tieu-de-kien-thuc">
        <div class="section__header">
            <div>
                <p class="section__label">Có thể bạn chưa biết</p>
                <h2 class="section__title" id="tieu-de-kien-thuc">Kiến thức thú cưng</h2>
            </div>
            <a class="button button--outline button--medium section__more" href="blog.php">
                Xem thêm
                <img src="assets/images/icons/chevron-right.svg" width="20" height="20" alt="">
            </a>
        </div>
        <div class="post-grid">
            <?php foreach (array_slice($published_posts, 0, 3, true) as $post_id => $post): ?>
                <?php require __DIR__ . '/../includes/partials/post-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
