<ul class="order-items">
    <?php foreach ($order['items'] as $order_item): ?>
        <li>
            <img src="<?= e($asset_base) ?>assets/images/products/<?= e($products[$order_item['product_id']]['image']) ?>" width="64" height="64" alt="">
            <div>
                <strong><?= e($order_item['name']) ?></strong>
                <p><?= e(format_price($order_item['price'])) ?> × <?= e($order_item['quantity']) ?></p>
            </div>
            <strong><?= e(format_price($order_item['price'] * $order_item['quantity'])) ?></strong>
        </li>
    <?php endforeach; ?>
</ul>
<dl class="order-total">
    <div><dt>Tạm tính</dt><dd><?= e(format_price(order_total($order))) ?></dd></div>
    <div><dt>Phí giao hàng</dt><dd>Xác nhận sau</dd></div>
    <div class="order-total__final"><dt>Tổng chưa gồm phí giao</dt><dd><?= e(format_price(order_total($order))) ?></dd></div>
</dl>
