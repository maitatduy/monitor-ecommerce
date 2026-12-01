<?php
$signed_in_user = current_user();
$nav_items = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Thú cưng', 'url' => 'category.php'],
    ['label' => 'Sản phẩm', 'url' => 'products.php'],
    ['label' => 'Giới thiệu', 'url' => 'about.php'],
    ['label' => 'Liên hệ', 'url' => 'contact.php'],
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
    <script src="assets/js/cart.js" defer></script>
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
                    <li><a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
                <li class="site-nav__account"><a href="blog.php">Kiến thức</a></li>
                <?php if ($signed_in_user === null): ?>
                    <li class="site-nav__account"><a href="login.php">Đăng nhập</a></li>
                    <li class="site-nav__account"><a href="register.php">Đăng ký</a></li>
                <?php else: ?>
                    <li class="site-nav__account"><a href="account.php">Tài khoản</a></li>
                    <li class="site-nav__account">
                        <form method="post" action="logout.php">
                            <?= csrf_field() ?>
                            <button class="site-nav__logout" type="submit">Đăng xuất</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="site-header__actions">
            <?php if ($signed_in_user === null): ?>
                <a class="site-header__login" href="login.php">Đăng nhập</a>
                <a class="button button--primary button--medium button--bold" href="register.php">Tham gia cộng đồng</a>
            <?php else: ?>
                <a class="site-header__login" href="account.php">Tài khoản</a>
                <form method="post" action="logout.php">
                    <?= csrf_field() ?>
                    <button class="button button--outline button--medium button--bold" type="submit">Đăng xuất</button>
                </form>
            <?php endif; ?>
        </div>
        <a class="cart-link" href="cart.php" aria-label="Giỏ hàng, 0 sản phẩm" data-cart-link>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.8L20 8H6"/>
                <circle cx="9" cy="20" r="1"/>
                <circle cx="17" cy="20" r="1"/>
            </svg>
            <span class="cart-link__count" data-cart-count hidden>0</span>
        </a>
    </div>
</header>
