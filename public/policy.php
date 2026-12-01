<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$policies = [
    'shipping' => [
        'title' => 'Chính sách giao hàng',
        'sections' => [
            'Khu vực và thời gian giao hàng' => 'Cửa hàng cần bổ sung khu vực phục vụ và thời gian giao dự kiến.',
            'Phí giao hàng' => 'Cửa hàng cần bổ sung cách tính phí giao hàng.',
            'Kiểm tra khi nhận hàng' => 'Cửa hàng cần bổ sung quy định kiểm tra sản phẩm khi nhận.',
        ],
    ],
    'returns' => [
        'title' => 'Chính sách đổi trả',
        'sections' => [
            'Điều kiện đổi trả' => 'Cửa hàng cần bổ sung thời hạn và điều kiện áp dụng cho từng loại sản phẩm.',
            'Cách yêu cầu đổi trả' => 'Cửa hàng cần bổ sung các bước gửi yêu cầu và giấy tờ cần có.',
            'Hoàn tiền' => 'Cửa hàng cần bổ sung hình thức và thời gian hoàn tiền.',
        ],
    ],
    'privacy' => [
        'title' => 'Chính sách bảo mật',
        'sections' => [
            'Thông tin được thu thập' => 'Cửa hàng cần liệt kê thông tin thu thập và mục đích sử dụng.',
            'Lưu trữ và chia sẻ' => 'Cửa hàng cần bổ sung thời gian lưu trữ và các bên được nhận thông tin.',
            'Quyền của khách hàng' => 'Cửa hàng cần bổ sung cách xem, sửa hoặc yêu cầu xóa thông tin.',
        ],
    ],
    'terms' => [
        'title' => 'Điều khoản dịch vụ',
        'sections' => [
            'Tài khoản' => 'Cửa hàng cần bổ sung quy định về việc tạo và sử dụng tài khoản.',
            'Đặt hàng và thanh toán' => 'Cửa hàng cần bổ sung quy định xác nhận, thanh toán và hủy đơn.',
            'Trách nhiệm của các bên' => 'Cửa hàng cần bổ sung quyền và trách nhiệm của cửa hàng và khách hàng.',
        ],
    ],
];

$policy_key = get_text('page');

if (!array_key_exists($policy_key, $policies)) {
    show_not_found('Trang chính sách này không tồn tại.');
}

$policy = $policies[$policy_key];
$page_title = $policy['title'] . ' - Monito';
$page_description = $policy['title'] . ' của Monito.';
$page_styles = ['shop.css'];
$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => 'index.php'],
    ['label' => $policy['title'], 'url' => null],
];

require __DIR__ . '/../includes/partials/header.php';
?>
<main class="page" id="noi-dung">
    <div class="container shop-page">
        <?php require __DIR__ . '/../includes/partials/breadcrumb.php'; ?>
        <article class="article">
            <h1><?= e($policy['title']) ?></h1>
            <p class="form-message">Đây là nội dung mẫu, chưa phải chính sách chính thức của cửa hàng.</p>
            <?php foreach ($policy['sections'] as $title => $content): ?>
                <section>
                    <h2><?= e($title) ?></h2>
                    <p><?= e($content) ?></p>
                </section>
            <?php endforeach; ?>
        </article>
    </div>
</main>
<?php require __DIR__ . '/../includes/partials/footer.php'; ?>
