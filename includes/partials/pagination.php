<?php
$page_url = fn (int $page): string => '?' . http_build_query([...$query, 'page' => $page]) . '#danh-sach';
$visible_pages = array_unique([1, ...range(max(1, $current_page - 1), min($total_pages, $current_page + 1)), $total_pages]);
$previous_visible = 0;
?>
<nav class="pagination" aria-label="Phân trang">
    <ol>
        <?php if ($current_page > 1): ?>
            <li><a href="<?= e($page_url($current_page - 1)) ?>" aria-label="Trang trước">←</a></li>
        <?php endif; ?>
        <?php foreach ($visible_pages as $page): ?>
            <?php if ($page > $previous_visible + 1): ?>
                <li><span>...</span></li>
            <?php endif; ?>
            <li><a href="<?= e($page_url($page)) ?>" aria-label="Trang <?= e($page) ?>"<?= $page === $current_page ? ' aria-current="page"' : '' ?>><?= e($page) ?></a></li>
            <?php $previous_visible = $page; ?>
        <?php endforeach; ?>
        <?php if ($current_page < $total_pages): ?>
            <li><a href="<?= e($page_url($current_page + 1)) ?>" aria-label="Trang sau">→</a></li>
        <?php endif; ?>
    </ol>
</nav>
