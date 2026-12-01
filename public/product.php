<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/queries.php';

$id = require_id();
$detail = get_pet($id) ?? show_not_found('Bé thú cưng này không tồn tại hoặc đã có chủ mới.');

$page_title = $detail['name'] . ' - Monito';
$page_description = 'Thông tin chi tiết về bé ' . $detail['name'] . ' tại Monito.';
$page_styles = ['product.css'];

$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Thú cưng', 'url' => 'category.php'],
    ['label' => $detail['name'], 'url' => null],
];

$unknown = 'Đang cập nhật';
$attributes = [
    'Mã' => $detail['code'],
    'Giới tính' => PET_GENDERS[$detail['gender']],
    'Tuổi' => $detail['age'],
    'Danh mục' => $detail['category_name'] ?? $unknown,
    'Kích thước' => PET_SIZES[$detail['size']] ?? $unknown,
    'Màu lông' => PET_COLORS[$detail['color']]['label'] ?? $unknown,
    'Tiêm phòng' => $detail['is_vaccinated'] ? 'Đã tiêm' : $unknown,
    'Tẩy giun' => $detail['is_dewormed'] ? 'Đã tẩy giun' : $unknown,
    'Giấy chứng nhận' => $detail['is_certified'] ? 'Có' : $unknown,
    'Microchip' => $detail['has_microchip'] ? 'Có' : $unknown,
    'Địa điểm' => $detail['location'] ?? $unknown,
    'Ngày đăng' => format_date($detail['created_at']),
    'Thông tin thêm' => $detail['description'] ?? $unknown,
];

$gallery = [
    ['image' => $detail['image'], 'image_alt' => $detail['image_alt'] ?? 'Ảnh của ' . $detail['name'] . ' đang được cập nhật'],
    ...get_pet_images($id),
];
$customer_count = 5;

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page product-page" id="noi-dung">
    <article class="container product-detail">
        <div class="product-gallery"<?= count($gallery) > 1 ? ' data-gallery' : '' ?>>
            <div class="product-gallery__main">
                <img src="<?= e(image_url('pets', $gallery[0]['image'])) ?>" width="560" height="476" alt="<?= e($gallery[0]['image_alt']) ?>" data-gallery-main>
                <?php if (count($gallery) > 1): ?>
                    <button class="product-gallery__arrow product-gallery__arrow--previous" type="button" aria-label="Ảnh trước" data-gallery-previous>
                        <img src="assets/images/icons/chevron-right.svg" width="28" height="28" alt="">
                    </button>
                    <button class="product-gallery__arrow product-gallery__arrow--next" type="button" aria-label="Ảnh sau" data-gallery-next>
                        <img src="assets/images/icons/chevron-right.svg" width="28" height="28" alt="">
                    </button>
                <?php endif; ?>
            </div>
            <?php if (count($gallery) > 1): ?>
                <div class="product-gallery__thumbnails">
                    <?php foreach ($gallery as $index => $image): ?>
                        <button type="button" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>" data-gallery-thumbnail>
                            <img src="<?= e(image_url('pets', $image['image'])) ?>" width="94" height="94" alt="<?= e($image['image_alt']) ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="product-summary">
            <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>
            <p class="product-summary__sku">Mã <?= e($detail['code']) ?></p>
            <h1 class="product-summary__name"><?= e($detail['name']) ?></h1>
            <p class="product-summary__price"><?= e(format_price($detail['price'])) ?></p>
            <div class="product-summary__actions">
                <a class="button button--primary button--medium button--bold" href="contact.php">Liên hệ</a>
                <button class="button button--outline button--medium button--bold" type="button" disabled>Chat với Monito</button>
            </div>

            <h2 class="product-summary__heading">Thông tin</h2>
            <dl class="product-attributes">
                <?php foreach ($attributes as $label => $value): ?>
                    <div>
                        <dt><?= e($label) ?></dt>
                        <dd>
                            <?php foreach (explode("\n", $value) as $line): ?>
                                <span><?= e($line) ?></span>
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
            <?php foreach (get_related_pets($id) as $pet): ?>
                <?php require __DIR__ . '/../includes/partials/pet-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
