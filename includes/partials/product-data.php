<?php
$cart_products = array_map(
    fn (array $product): array => [
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => 'assets/images/products/' . $product['image'],
    ],
    $products
);
?>
<script type="application/json" id="product-data"><?= json_encode((object) $cart_products, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
