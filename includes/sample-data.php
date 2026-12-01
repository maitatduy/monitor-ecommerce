<?php

declare(strict_types=1);

$pets = [
    ['code' => 'MO231', 'name' => 'Pomeranian trắng', 'gender' => 'Đực', 'age' => '2 tháng', 'price' => 6900000, 'image' => 'pomeranian-white.webp', 'alt' => 'Chó Pomeranian trắng trong chiếc hộp màu cam'],
    ['code' => 'MO502', 'name' => 'Poodle Tiny vàng', 'gender' => 'Cái', 'age' => '2 tháng', 'price' => 3900000, 'image' => 'poodle-yellow.webp', 'alt' => 'Chó Poodle Tiny vàng đeo vòng hoa'],
    ['code' => 'MO102', 'name' => 'Poodle Tiny nâu đỏ', 'gender' => 'Đực', 'age' => '2 tháng', 'price' => 4000000, 'image' => 'poodle-sepia.webp', 'alt' => 'Chó Poodle Tiny nâu đỏ trên thảm lông'],
    ['code' => 'MO512', 'name' => 'Alaskan Malamute xám', 'gender' => 'Đực', 'age' => '2 tháng', 'price' => 8900000, 'image' => 'alaskan-grey.webp', 'alt' => 'Chó Alaskan Malamute xám trắng đang thè lưỡi'],
    ['code' => 'MO231', 'name' => 'Pembroke Corgi kem', 'gender' => 'Đực', 'age' => '2 tháng', 'price' => 7900000, 'image' => 'corgi-cream.webp', 'alt' => 'Chó Pembroke Corgi màu kem'],
    ['code' => 'MO502', 'name' => 'Pembroke Corgi ba màu', 'gender' => 'Cái', 'age' => '2 tháng', 'price' => 9000000, 'image' => 'corgi-tricolor.webp', 'alt' => 'Chó Pembroke Corgi ba màu'],
    ['code' => 'MO231', 'name' => 'Pomeranian trắng', 'gender' => 'Cái', 'age' => '2 tháng', 'price' => 6500000, 'image' => 'pomeranian-brown-white.webp', 'alt' => 'Chó Pomeranian trắng pha nâu'],
    ['code' => 'MO512', 'name' => 'Poodle Tiny bò sữa', 'gender' => 'Đực', 'age' => '2 tháng', 'price' => 5000000, 'image' => 'poodle-dairy-cow.webp', 'alt' => 'Chó Poodle Tiny lông đen trắng'],
];

$products = [
    ['name' => 'Thức ăn Reflex Plus vị cá hồi cho mèo trưởng thành', 'category' => 'Thức ăn cho chó', 'size' => '385g', 'price' => 140000, 'gift' => 'Tặng đồ chơi và bình lắc', 'image' => 'zealandia-salmon.webp', 'alt' => 'Lon thức ăn Zealandia vị cá hồi', 'image_scale' => 0.8409],
    ['name' => 'Thức ăn Reflex Plus vị cá hồi cho mèo trưởng thành', 'category' => 'Thức ăn cho mèo', 'size' => '1,5kg', 'price' => 165000, 'gift' => 'Tặng đồ chơi và bình lắc', 'image' => 'reflex-salmon.webp', 'alt' => 'Túi thức ăn cho mèo Reflex Plus vị cá hồi', 'image_scale' => 0.9015],
    ['name' => 'Bóng cào móng quấn dây sisal cho mèo con', 'category' => 'Đồ chơi', 'size' => null, 'price' => 1100000, 'gift' => 'Tặng thức ăn cho mèo', 'image' => 'scratching-ball.webp', 'alt' => 'Mèo con nằm dưới quả bóng cào móng', 'image_scale' => 1],
    ['name' => 'Ổ nằm ấm áp cho mèo', 'category' => 'Đồ chơi', 'size' => null, 'price' => 410000, 'gift' => 'Tặng thức ăn cho mèo', 'image' => 'warm-nest.webp', 'alt' => 'Mèo ngủ trong ổ bông màu xám trắng', 'image_scale' => 1],
    ['name' => 'NaturVet Omega-Gold bổ sung dầu cá hồi cho chó', 'category' => 'Thức ăn cho chó', 'size' => '385g', 'price' => 350000, 'gift' => 'Tặng đồ chơi và bình lắc', 'image' => 'omega-gold.webp', 'alt' => 'Hộp NaturVet Omega-Gold bổ sung dầu cá hồi', 'image_scale' => 0.7652],
    ['name' => 'Trang phục cao bồi cưỡi ngựa cho thú cưng', 'category' => 'Trang phục', 'size' => '1,5kg', 'price' => 500000, 'gift' => 'Tặng đồ chơi và bình lắc', 'image' => 'cowboy-costume.webp', 'alt' => 'Chó Corgi mặc trang phục có hình cao bồi trên lưng', 'image_scale' => 1],
    ['name' => 'Băng đô hình đùi gà cho thú cưng', 'category' => 'Trang phục', 'size' => null, 'price' => 400000, 'gift' => 'Tặng thức ăn cho mèo', 'image' => 'drumstick-headband.webp', 'alt' => 'Mèo trắng đeo băng đô hình đùi gà', 'image_scale' => 1],
    ['name' => 'Thú nhồi bông cho thú cưng', 'category' => 'Đồ chơi', 'size' => null, 'price' => 250000, 'gift' => 'Tặng thức ăn và bình lắc', 'image' => 'plush-squid.webp', 'alt' => 'Đồ chơi mực nhồi bông màu hồng', 'image_scale' => 1],
];

$brands = [
    ['name' => 'Sheba', 'image' => 'sheba.webp', 'width' => 88, 'height' => 64],
    ['name' => 'Whiskas', 'image' => 'whiskas.webp', 'width' => 114, 'height' => 114],
    ['name' => 'Bakers', 'image' => 'bakers.webp', 'width' => 104, 'height' => 46],
    ['name' => 'Felix', 'image' => 'felix.webp', 'width' => 92, 'height' => 64],
    ['name' => 'Good Boy', 'image' => 'good-boy.webp', 'width' => 92, 'height' => 92],
    ['name' => "Butcher's", 'image' => 'butchers.webp', 'width' => 130, 'height' => 56],
    ['name' => 'Pedigree', 'image' => 'pedigree.webp', 'width' => 116, 'height' => 72],
];
