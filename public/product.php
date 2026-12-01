<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$page_title = 'Shiba Inu Sepia - Monito';
$page_description = 'Thông tin chi tiết về bé Shiba Inu Sepia tại Monito.';
$page_styles = ['product.css'];

$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Chó', 'url' => null],
    ['label' => 'Chó lớn', 'url' => null],
    ['label' => 'Shiba Inu Sepia', 'url' => null],
];

$detail = [
    'sku' => '#1000078',
    'name' => 'Shiba Inu Sepia',
    'price' => 34000000,
    'attributes' => [
        'Mã' => ['#1000078'],
        'Giới tính' => ['Cái'],
        'Tuổi' => ['2 tháng'],
        'Kích thước' => ['Nhỏ'],
        'Màu lông' => ['Màu mơ và nâu vàng'],
        'Tiêm phòng' => ['Đã tiêm'],
        'Tẩy giun' => ['Đã tẩy giun'],
        'Giấy chứng nhận' => ['Có (MKA)'],
        'Microchip' => ['Có'],
        'Địa điểm' => ['Việt Nam'],
        'Ngày đăng' => ['12/10/2022'],
        'Thông tin thêm' => [
            'Shih Tzu thuần chủng.',
            'Thể trạng tốt.',
            'Có giấy chứng nhận MKA và microchip.',
            'Bố thuộc dòng chó từng đạt giải.',
        ],
    ],
];

$gallery_count = 6;
$customer_count = 5;

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page product-page" id="noi-dung">
    <article class="container product-detail">
        <div class="product-gallery" data-gallery>
            <div class="product-gallery__main">
                <img src="assets/images/placeholder.svg" width="560" height="476" alt="Ảnh 1 của <?= e($detail['name']) ?> đang được cập nhật" data-gallery-main>
                <button class="product-gallery__arrow product-gallery__arrow--previous" type="button" aria-label="Ảnh trước" data-gallery-previous>
                    <img src="assets/images/icons/chevron-right.svg" width="28" height="28" alt="">
                </button>
                <button class="product-gallery__arrow product-gallery__arrow--next" type="button" aria-label="Ảnh sau" data-gallery-next>
                    <img src="assets/images/icons/chevron-right.svg" width="28" height="28" alt="">
                </button>
            </div>
            <div class="product-gallery__thumbnails">
                <?php for ($i = 1; $i <= $gallery_count; $i++): ?>
                    <button type="button" aria-pressed="<?= $i === 1 ? 'true' : 'false' ?>" data-gallery-thumbnail>
                        <img src="assets/images/placeholder.svg" width="94" height="94" alt="Ảnh <?= e($i) ?> của <?= e($detail['name']) ?> đang được cập nhật">
                    </button>
                <?php endfor; ?>
            </div>
        </div>

        <div class="product-summary">
            <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>
            <p class="product-summary__sku">Mã <?= e($detail['sku']) ?></p>
            <h1 class="product-summary__name"><?= e($detail['name']) ?></h1>
            <p class="product-summary__price"><?= e(format_price($detail['price'])) ?></p>
            <div class="product-summary__actions">
                <button class="button button--primary button--medium button--bold" type="button" disabled>Liên hệ</button>
                <button class="button button--outline button--medium button--bold" type="button" disabled>Chat với Monito</button>
            </div>

            <h2 class="product-summary__heading">Thông tin</h2>
            <dl class="product-attributes">
                <?php foreach ($detail['attributes'] as $label => $values): ?>
                    <div>
                        <dt><?= e($label) ?></dt>
                        <dd>
                            <?php foreach ($values as $value): ?>
                                <span><?= e($value) ?></span>
                            <?php endforeach; ?>
                        </dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>

        <ul class="product-guarantees">
            <li>Bảo đảm sức khỏe 100%</li>
            <li>Bảo đảm định danh 100%</li>
        </ul>
    </article>

    <section class="container customers" aria-labelledby="tieu-de-khach-hang">
        <h2 id="tieu-de-khach-hang">Khách hàng thân yêu</h2>
        <ul class="customers__list" tabindex="0" aria-labelledby="tieu-de-khach-hang">
            <?php for ($i = 1; $i <= $customer_count; $i++): ?>
                <li><img src="assets/images/placeholder.svg" width="248" height="340" alt="Ảnh khách hàng <?= e($i) ?> đang được cập nhật" loading="lazy"></li>
            <?php endfor; ?>
        </ul>
    </section>

    <section class="section container" aria-labelledby="tieu-de-xem-them">
        <div class="section__header">
            <div>
                <p class="section__label">Có gì mới?</p>
                <h2 class="section__title" id="tieu-de-xem-them">Xem thêm các bé cún</h2>
            </div>
        </div>
        <div class="card-grid">
            <?php foreach (array_slice($pets, 0, 4) as $pet): ?>
                <?php require __DIR__ . '/../includes/partials/pet-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
