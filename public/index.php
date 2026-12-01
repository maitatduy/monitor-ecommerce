<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$page_title = 'Monito - Thú cưng và phụ kiện';
$page_description = 'Monito có nhiều thú cưng đáng yêu cùng thức ăn, đồ chơi và phụ kiện.';

$products = [
    ['name' => 'Thức ăn Reflex Plus vị cá hồi cho mèo trưởng thành', 'category' => 'Thức ăn cho chó', 'size' => '385g', 'price' => 140000, 'gift' => 'Tặng đồ chơi và bình lắc', 'image' => 'zealandia-salmon.webp', 'alt' => 'Lon thức ăn Zealandia vị cá hồi', 'image_scale' => 0.8409],
    ['name' => 'Thức ăn Reflex Plus vị cá hồi cho mèo trưởng thành', 'category' => 'Thức ăn cho mèo', 'size' => '1,5kg', 'price' => 165000, 'gift' => 'Tặng đồ chơi và bình lắc', 'image' => 'reflex-salmon.webp', 'alt' => 'Túi thức ăn cho mèo Reflex Plus vị cá hồi', 'image_scale' => 0.9015],
    ['name' => 'Bóng cào móng quấn dây sisal cho mèo con', 'category' => 'Đồ chơi', 'size' => null, 'price' => 1100000, 'gift' => 'Tặng thức ăn cho mèo', 'image' => 'scratching-ball.webp', 'alt' => 'Mèo con nằm dưới quả bóng cào móng', 'image_scale' => 1],
    ['name' => 'Ổ nằm ấm áp cho mèo', 'category' => 'Đồ chơi', 'size' => null, 'price' => 410000, 'gift' => 'Tặng thức ăn cho mèo', 'image' => 'warm-nest.webp', 'alt' => 'Mèo ngủ trong ổ bông màu xám trắng', 'image_scale' => 1],
    ['name' => 'NaturVet Omega-Gold bổ sung dầu cá hồi cho chó', 'category' => 'Thức ăn cho chó', 'size' => '385g', 'price' => 350000, 'gift' => 'Tặng đồ chơi và bình lắc', 'image' => 'omega-gold.webp', 'alt' => 'Hộp NaturVet Omega-Gold bổ sung dầu cá hồi', 'image_scale' => 0.7652],
    ['name' => 'Trang phục cao bồi cưỡi ngựa cho thú cưng', 'category' => 'Trang phục', 'size' => '1,5kg', 'price' => 500000, 'gift' => 'Tặng đồ chơi và bình lắc', 'image' => 'cowboy-costume.webp', 'alt' => 'Chó Corgi mặc trang phục có hình cao bồi trên lưng', 'image_scale' => 1],
    ['name' => 'Băng đô hình đùi gà cho thú cưng', 'category' => 'Trang phục', 'size' => null, 'price' => 400000, 'gift' => 'Tặng thức ăn cho mèo', 'image' => 'drumstick-headband.webp', 'alt' => 'Mèo trắng đeo băng đô hình đùi gà', 'image_scale' => 1],
    ['name' => 'Thú nhồi bông cho thú cưng', 'category' => 'Đồ chơi', 'size' => null, 'price' => 250000, 'gift' => 'Tặng thức ăn và bình lắc', 'image' => 'plush-squid.webp', 'alt' => 'Đồ chơi mực nhồi bông màu hồng', 'image_scale' => 1],
];

$brands = [
    ['name' => 'Sheba', 'image' => 'sheba.webp', 'width' => 88, 'height' => 64],
    ['name' => 'Whiskas', 'image' => 'whiskas.webp', 'width' => 114, 'height' => 114],
    ['name' => 'Bakers', 'image' => 'bakers.webp', 'width' => 104, 'height' => 46],
    ['name' => 'Felix', 'image' => 'felix.webp', 'width' => 92, 'height' => 64],
    ['name' => 'Good Boy', 'image' => 'good-boy.webp', 'width' => 92, 'height' => 92],
    ['name' => "Butcher's", 'image' => 'butchers.webp', 'width' => 130, 'height' => 56],
    ['name' => 'Pedigree', 'image' => 'pedigree.webp', 'width' => 116, 'height' => 72],
];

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
                <button class="button button--outline" type="button" disabled>
                    Giới thiệu
                    <img src="assets/images/icons/play-circle.svg" width="24" height="24" alt="">
                </button>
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
                    <button class="button button--outline" type="button" disabled>
                        Giới thiệu
                        <img src="assets/images/icons/play-circle.svg" width="24" height="24" alt="">
                    </button>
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
            <button class="button button--outline button--medium section__more" type="button" disabled>
                Xem thêm
                <img src="assets/images/icons/chevron-right.svg" width="20" height="20" alt="">
            </button>
        </div>
        <div class="card-grid">
            <?php foreach ($products as $product): ?>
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
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
