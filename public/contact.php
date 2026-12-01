<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Liên hệ - Monito';
$page_description = 'Gửi câu hỏi cho Monito.';
$page_styles = ['shop.css'];
$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => 'Liên hệ', 'url' => null],
];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>
        <div class="page-heading">
            <h1>Liên hệ với Monito</h1>
            <p>Bạn cần hỏi về thú cưng, sản phẩm hoặc đơn hàng? Hãy để lại lời nhắn.</p>
        </div>
        <div class="checkout-layout">
            <form class="shop-panel" method="post" data-demo-form>
                <h2>Gửi lời nhắn</h2>
                <div class="form-grid">
                    <div class="field">
                        <label for="contact-name">Họ và tên</label>
                        <input class="input" id="contact-name" name="full_name" autocomplete="name" maxlength="100" required>
                    </div>
                    <div class="field">
                        <label for="contact-email">Email</label>
                        <input class="input" id="contact-email" name="email" type="email" autocomplete="email" required>
                    </div>
                    <div class="field form-grid__full">
                        <label for="contact-subject">Chủ đề</label>
                        <input class="input" id="contact-subject" name="subject" maxlength="150" required>
                    </div>
                    <div class="field form-grid__full">
                        <label for="contact-message">Nội dung</label>
                        <textarea class="input" id="contact-message" name="message" maxlength="2000" required></textarea>
                    </div>
                </div>
                <p class="form-message" role="status" hidden>Chức năng liên hệ đang được phát triển. Lời nhắn của bạn chưa được gửi đi.</p>
                <button class="button button--primary" type="submit">Gửi lời nhắn</button>
            </form>
            <aside class="shop-panel" aria-labelledby="thong-tin-cua-hang">
                <h2 id="thong-tin-cua-hang">Thông tin cửa hàng</h2>
                <dl class="info-list">
                    <div><dt>Địa chỉ</dt><dd>Đang cập nhật</dd></div>
                    <div><dt>Điện thoại</dt><dd>Đang cập nhật</dd></div>
                    <div><dt>Email</dt><dd>Đang cập nhật</dd></div>
                    <div><dt>Giờ làm việc</dt><dd>Đang cập nhật</dd></div>
                </dl>
            </aside>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
