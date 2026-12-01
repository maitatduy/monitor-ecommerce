<nav class="breadcrumb" aria-label="Đường dẫn trang">
    <ol>
        <?php foreach ($breadcrumbs as $breadcrumb): ?>
            <li>
                <?php if ($breadcrumb['url'] !== null): ?>
                    <a href="<?= e($breadcrumb['url']) ?>"><?= e($breadcrumb['label']) ?></a>
                <?php else: ?>
                    <span><?= e($breadcrumb['label']) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
