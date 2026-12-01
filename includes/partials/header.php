<?php
$nav_items = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Danh mục', 'url' => 'category.php'],
    ['label' => 'Giới thiệu', 'url' => null],
    ['label' => 'Liên hệ', 'url' => null],
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_description) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php foreach ($page_styles ?? [] as $page_style): ?>
        <link rel="stylesheet" href="assets/css/<?= e($page_style) ?>">
    <?php endforeach; ?>
    <script src="assets/js/main.js" defer></script>
</head>
<body>
<a class="skip-link" href="#noi-dung">Đến nội dung chính</a>
<header class="site-header">
    <div class="container site-header__inner">
        <button class="icon-button site-header__toggle" type="button" data-toggle aria-label="Mở menu" aria-expanded="false" aria-controls="menu-chinh">
            <img src="assets/images/icons/menu.svg" width="32" height="32" alt="">
        </button>

        <a class="logo" href="index.php" aria-label="Monito - Trang chủ">
            <picture>
                <source media="(min-width: 1200px)" srcset="assets/images/icons/logo-wordmark.svg">
                <img class="logo__wordmark" src="assets/images/icons/logo-wordmark-mobile.svg" alt="">
            </picture>
            <picture>
                <source media="(min-width: 1200px)" srcset="assets/images/icons/logo-tagline.svg">
                <img class="logo__tagline" src="assets/images/icons/logo-tagline-mobile.svg" alt="">
            </picture>
        </a>

        <nav class="site-nav" id="menu-chinh" aria-label="Menu chính">
            <ul class="site-nav__list">
                <?php foreach ($nav_items as $item): ?>
                    <li>
                        <?php if ($item['url'] !== null): ?>
                            <a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a>
                        <?php else: ?>
                            <a role="link" aria-disabled="true"><?= e($item['label']) ?></a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <li class="site-nav__account"><a href="login.php">Đăng nhập</a></li>
                <li class="site-nav__account"><a href="register.php">Đăng ký</a></li>
            </ul>
        </nav>

        <div class="site-header__actions">
            <a class="site-header__login" href="login.php">Đăng nhập</a>
            <a class="button button--primary button--medium button--bold" href="register.php">Tham gia cộng đồng</a>
        </div>
    </div>
</header>
