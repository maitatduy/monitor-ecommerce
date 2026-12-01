<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Hoàn tất đặt hàng thử - Monito';
$page_description = 'Trang mẫu sau khi đặt hàng.';
$page_styles = ['shop.css'];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <section class="container empty-state">
        <span class="success-icon" aria-hidden="true">✓</span>
        <h1>Cảm ơn bạn!</h1>
        <p>Bạn đã hoàn tất bước đặt hàng thử. Đây là bản mẫu nên đơn hàng chưa được tạo.</p>
        <div class="button-group">
            <a class="button button--outline" href="index.php">Về trang chủ</a>
            <a class="button button--primary" href="products.php">Mua tiếp</a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
