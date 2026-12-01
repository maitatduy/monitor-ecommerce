<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/queries.php';

$page_title = 'Thú cưng - Monito';
$page_description = 'Xem các bé thú cưng tại Monito.';
$page_styles = ['category.css', 'shop.css'];

$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Thú cưng', 'url' => null],
];

$filters = [
    'gender' => get_choices('gender', array_keys(PET_GENDERS)),
    'color' => get_choices('color', array_keys(PET_COLORS)),
    'size' => get_choices('size', array_keys(PET_SIZES)),
    'min_price' => get_number('min_price', 0),
    'max_price' => get_number('max_price', 0),
];
$sort = get_text('sort');
$sort = array_key_exists($sort, PRICE_SORTS) ? $sort : '';
$page_size = 6;
$total_pets = count_pets($filters);
$total_pages = max(1, (int) ceil($total_pets / $page_size));
$current_page = min(get_number('page') ?? 1, $total_pages);
$pets = get_pets($filters, $sort, $page_size, ($current_page - 1) * $page_size);
$query = array_filter([...$filters, 'sort' => $sort], fn (mixed $value): bool => $value !== null && $value !== '' && $value !== []);

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container">
        <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>

        <section class="category-banner" aria-labelledby="tieu-de-banner">
            <span class="category-banner__shape" aria-hidden="true"></span>
            <img class="category-banner__image" src="assets/images/hero/puppies.webp" alt="Những chú chó đáng yêu tại Monito">
            <div class="category-banner__content">
                <h2 class="category-banner__title" id="tieu-de-banner">Thêm bạn mới <span>Thêm ngàn niềm vui!</span></h2>
                <p class="category-banner__text">Thú cưng là người bạn luôn mang đến niềm vui mỗi ngày. Monito có hơn 200 thú cưng để bạn lựa chọn!</p>
                <div class="button-group">
                    <a class="button category-banner__outline" href="about.php">
                        Giới thiệu
                        <img src="assets/images/icons/play-circle.svg" width="24" height="24" alt="">
                    </a>
                    <a class="button category-banner__light" href="#danh-sach">Khám phá ngay</a>
                </div>
            </div>
        </section>

        <div class="category-layout" id="danh-sach">
            <div class="category-heading">
                <h1>Thú cưng</h1>
                <p><?= e($total_pets) ?> bé</p>
            </div>

            <label class="category-sort">
                <span class="visually-hidden">Sắp xếp</span>
                <select name="sort" form="pet-filter" data-auto-submit>
                    <option value="">Mới nhất</option>
                    <option value="price_asc"<?= $sort === 'price_asc' ? ' selected' : '' ?>>Giá thấp đến cao</option>
                    <option value="price_desc"<?= $sort === 'price_desc' ? ' selected' : '' ?>>Giá cao đến thấp</option>
                </select>
            </label>

            <button class="category-filter-toggle" type="button" data-toggle aria-expanded="false" aria-controls="bo-loc">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 5h16l-6 7v6l-4 2v-8L4 5Z"/>
                </svg>
                Bộ lọc
            </button>

            <aside class="category-filter" id="bo-loc" aria-labelledby="tieu-de-bo-loc">
                <h2 id="tieu-de-bo-loc">Bộ lọc</h2>
                <form id="pet-filter" method="get" action="category.php#danh-sach">
                    <fieldset>
                        <legend>Giới tính</legend>
                        <?php foreach (PET_GENDERS as $value => $label): ?>
                            <label class="check">
                                <input type="checkbox" name="gender[]" value="<?= e($value) ?>"<?= in_array($value, $filters['gender'], true) ? ' checked' : '' ?>>
                                <?= e($label) ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset>
                        <legend>Màu lông</legend>
                        <?php foreach (PET_COLORS as $value => $color): ?>
                            <label class="check">
                                <input type="checkbox" name="color[]" value="<?= e($value) ?>"<?= in_array($value, $filters['color'], true) ? ' checked' : '' ?>>
                                <span class="check__color" style="background: <?= e($color['swatch']) ?>"></span>
                                <?= e($color['label']) ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset>
                        <legend>Giá (VND)</legend>
                        <div class="price-range">
                            <input type="number" name="min_price" min="0" step="1" value="<?= e($filters['min_price']) ?>" placeholder="Từ" aria-label="Giá thấp nhất">
                            <input type="number" name="max_price" min="0" step="1" value="<?= e($filters['max_price']) ?>" placeholder="Đến" aria-label="Giá cao nhất">
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Kích thước</legend>
                        <?php foreach (PET_SIZES as $value => $label): ?>
                            <label class="check">
                                <input type="checkbox" name="size[]" value="<?= e($value) ?>"<?= in_array($value, $filters['size'], true) ? ' checked' : '' ?>>
                                <?= e($label) ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                    <div class="category-filter__actions">
                        <button class="button button--primary button--medium" type="submit">Áp dụng</button>
                        <a class="text-link" href="category.php#danh-sach">Xóa bộ lọc</a>
                    </div>
                </form>
            </aside>

            <div class="category-results">
                <h2 class="visually-hidden">Danh sách thú cưng</h2>
                <?php if ($pets !== []): ?>
                    <div class="card-grid category-grid">
                        <?php foreach ($pets as $pet): ?>
                            <?php require __DIR__ . '/../includes/partials/pet-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($total_pages > 1): ?>
                        <?php require __DIR__ . '/../includes/partials/pagination.php'; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <h3>Không có thú cưng phù hợp</h3>
                        <p>Bạn thử thay đổi bộ lọc nhé.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
