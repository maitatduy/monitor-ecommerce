<?php
$cart_products = [];

foreach (get_products() as $product) {
    $cart_products[$product['id']] = [
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => image_url('products', $product['image']),
    ];
}
?>
<script type="application/json" id="product-data"><?= json_encode((object) $cart_products, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
