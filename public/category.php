<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/sample-data.php';

$page_title = 'Chó nhỏ - Monito';
$page_description = 'Xem các bé cún tại Monito.';
$page_styles = ['category.css'];

$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Chó', 'url' => null],
    ['label' => 'Chó nhỏ', 'url' => null],
];

$category_pets = array_map(
    fn (int $index): array => $pets[$index],
    [1, 2, 3, 5, 4, 6, 7, 3, 0, 1, 2, 3, 5, 4, 6]
);

$filter_colors = [
    ['value' => 'red', 'label' => 'Đỏ', 'swatch' => '#ff564f'],
    ['value' => 'apricot', 'label' => 'Màu mơ', 'swatch' => '#ffb672'],
    ['value' => 'black', 'label' => 'Đen', 'swatch' => '#242b33'],
    ['value' => 'black-white', 'label' => 'Đen trắng', 'swatch' => 'linear-gradient(90deg, #242b33 50%, #ccd1d2 50%)'],
    ['value' => 'silver', 'label' => 'Bạc', 'swatch' => '#ccd1d2'],
    ['value' => 'tan', 'label' => 'Nâu vàng', 'swatch' => '#fff7ce'],
];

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
                    <button class="button category-banner__outline" type="button" disabled>
                        Giới thiệu
                        <img src="assets/images/icons/play-circle.svg" width="24" height="24" alt="">
                    </button>
                    <a class="button category-banner__light" href="#danh-sach">Khám phá ngay</a>
                </div>
            </div>
        </section>

        <div class="category-layout" id="danh-sach">
            <div class="category-heading">
                <h1>Chó nhỏ</h1>
                <p>52 bé cún</p>
            </div>

            <label class="category-sort">
                <span class="visually-hidden">Sắp xếp</span>
                <select disabled>
                    <option>Sắp xếp: Phổ biến</option>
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
                <form data-demo-form>
                    <fieldset>
                        <legend>Giới tính</legend>
                        <label class="check"><input type="checkbox" name="gender[]" value="male"> Đực</label>
                        <label class="check"><input type="checkbox" name="gender[]" value="female"> Cái</label>
                    </fieldset>

                    <fieldset>
                        <legend>Màu lông</legend>
                        <?php foreach ($filter_colors as $color): ?>
                            <label class="check">
                                <input type="checkbox" name="color[]" value="<?= e($color['value']) ?>">
                                <span class="check__color" style="background: <?= e($color['swatch']) ?>"></span>
                                <?= e($color['label']) ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset>
                        <legend>Giá (VND)</legend>
                        <div class="price-range">
                            <input type="number" name="min_price" min="0" step="100000" placeholder="Từ" aria-label="Giá thấp nhất">
                            <input type="number" name="max_price" min="0" step="100000" placeholder="Đến" aria-label="Giá cao nhất">
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Kích thước</legend>
                        <label class="check"><input type="checkbox" name="size[]" value="small"> Nhỏ</label>
                        <label class="check"><input type="checkbox" name="size[]" value="medium"> Vừa</label>
                        <label class="check"><input type="checkbox" name="size[]" value="large"> Lớn</label>
                    </fieldset>
                    <p class="form-message" role="status" hidden>Chức năng lọc đang được phát triển.</p>
                </form>
            </aside>

            <div class="category-results">
                <h2 class="visually-hidden">Danh sách thú cưng</h2>
                <div class="card-grid category-grid">
                    <?php foreach ($category_pets as $pet): ?>
                        <?php require __DIR__ . '/../includes/partials/pet-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <nav class="pagination" aria-label="Phân trang">
                    <ol>
                        <li><a role="link" aria-disabled="true" aria-label="Trang trước">←</a></li>
                        <li><a role="link" aria-disabled="true" aria-current="page">1</a></li>
                        <li><a role="link" aria-disabled="true">2</a></li>
                        <li><a role="link" aria-disabled="true">3</a></li>
                        <li class="pagination__wide"><a role="link" aria-disabled="true">4</a></li>
                        <li><span>...</span></li>
                        <li><a role="link" aria-disabled="true">28</a></li>
                        <li><a role="link" aria-disabled="true" aria-label="Trang sau">→</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
