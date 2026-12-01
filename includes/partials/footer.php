<footer class="site-footer">
    <div class="container">
        <form class="newsletter" method="post" data-demo-form>
            <h2 class="newsletter__title">Đăng ký ngay để không bỏ lỡ chương trình của chúng tôi</h2>
            <div class="newsletter__fields">
                <label class="visually-hidden" for="newsletter-email">Email nhận tin</label>
                <input class="input" id="newsletter-email" name="email" type="email" placeholder="Nhập email của bạn" autocomplete="email" required>
                <button class="button button--primary newsletter__button" type="submit">Đăng ký</button>
            </div>
            <p class="form-message newsletter__message" role="status" hidden>Chức năng nhận tin đang được phát triển. Email của bạn chưa được gửi đi.</p>
        </form>

        <nav class="site-footer__nav" aria-label="Liên kết cuối trang">
            <ul>
                <?php foreach ($nav_items as $item): ?>
                    <li><a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
                <li><a href="blog.php">Kiến thức</a></li>
                <li><a href="orders.php">Đơn hàng</a></li>
                <li><a href="policy.php?page=shipping">Giao hàng</a></li>
                <li><a href="policy.php?page=returns">Đổi trả</a></li>
            </ul>
        </nav>

        <div class="site-footer__bottom">
            <a class="logo" href="index.php" aria-label="Monito - Trang chủ">
                <img class="logo__wordmark" src="assets/images/icons/logo-wordmark.svg" alt="">
                <img class="logo__tagline" src="assets/images/icons/logo-tagline.svg" alt="">
            </a>
            <p class="site-footer__copyright">© 2022 Monito. Đã đăng ký bản quyền.</p>
            <ul class="site-footer__legal">
                <li><a href="policy.php?page=terms">Điều khoản dịch vụ</a></li>
                <li><a href="policy.php?page=privacy">Chính sách bảo mật</a></li>
            </ul>
        </div>
    </div>
</footer>
<p class="toast" role="status" data-toast></p>
</body>
</html>
