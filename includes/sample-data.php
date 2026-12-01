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

$categories = [
    ['name' => 'Chó nhỏ', 'type' => 'pet'],
    ['name' => 'Chó lớn', 'type' => 'pet'],
    ['name' => 'Thức ăn cho chó', 'type' => 'product'],
    ['name' => 'Thức ăn cho mèo', 'type' => 'product'],
    ['name' => 'Đồ chơi', 'type' => 'product'],
    ['name' => 'Trang phục', 'type' => 'product'],
];

$posts = [
    [
        'title' => 'Pomeranian là giống chó gì? Cách nhận biết chó Pomeranian',
        'excerpt' => 'Pomeranian là giống chó nhỏ, có bộ lông dày và tính cách lanh lợi.',
        'content' => "Pomeranian là giống chó nhỏ, thường được nhận biết nhờ bộ lông dày, tai dựng và đuôi cong trên lưng.\n\nKhi chọn một bé Pomeranian, bạn nên hỏi về nguồn gốc, tình trạng sức khỏe và lịch tiêm phòng. Bộ lông của bé cũng cần được chải thường xuyên.",
        'date' => '28/11/2026',
        'status' => 'published',
        'image' => 'assets/images/blog/pomeranian.webp',
    ],
    [
        'title' => 'Chế độ ăn cho chó mà bạn cần biết',
        'excerpt' => 'Khẩu phần ăn nên phù hợp với tuổi, cân nặng và tình trạng sức khỏe của chó.',
        'content' => "Nhu cầu ăn uống của chó thay đổi theo tuổi, cân nặng, mức vận động và tình trạng sức khỏe.\n\nBạn nên đổi thức ăn từ từ và luôn chuẩn bị nước sạch. Nếu bé bỏ ăn hoặc có dấu hiệu bất thường, hãy hỏi bác sĩ thú y.",
        'date' => '25/11/2026',
        'status' => 'published',
        'image' => null,
    ],
    [
        'title' => 'Vì sao chó cắn phá đồ đạc và cách phòng tránh',
        'excerpt' => 'Chó có thể cắn đồ khi mọc răng, buồn chán hoặc cần vận động nhiều hơn.',
        'content' => "Chó có thể cắn phá đồ đạc khi mọc răng, buồn chán, căng thẳng hoặc chưa được vận động đủ.\n\nHãy cất những đồ dễ gây nguy hiểm, chuẩn bị đồ chơi phù hợp và dành thời gian chơi cùng bé. Nếu tình trạng kéo dài, bạn nên hỏi bác sĩ thú y hoặc người huấn luyện.",
        'date' => '20/11/2026',
        'status' => 'published',
        'image' => null,
    ],
];

$payment_methods = [
    'cod' => 'Thanh toán khi nhận hàng',
    'bank_transfer' => 'Chuyển khoản ngân hàng',
];

$order_statuses = [
    'pending' => 'Chờ xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
];

$orders = [
    [
        'code' => 'DH0003',
        'date' => '01/12/2026',
        'status' => 'pending',
        'payment' => 'cod',
        'customer' => 'Khách hàng mẫu 1',
        'email' => 'khach1@example.com',
        'phone' => '0000000001',
        'address' => 'Địa chỉ mẫu 1',
        'note' => '',
        'items' => [
            ['product_id' => 1, 'name' => $products[1]['name'], 'price' => 165000, 'quantity' => 2],
            ['product_id' => 7, 'name' => $products[7]['name'], 'price' => 250000, 'quantity' => 1],
        ],
    ],
    [
        'code' => 'DH0002',
        'date' => '29/11/2026',
        'status' => 'shipping',
        'payment' => 'bank_transfer',
        'customer' => 'Khách hàng mẫu 1',
        'email' => 'khach1@example.com',
        'phone' => '0000000001',
        'address' => 'Địa chỉ mẫu 1',
        'note' => 'Gọi trước khi giao.',
        'items' => [
            ['product_id' => 3, 'name' => $products[3]['name'], 'price' => 410000, 'quantity' => 1],
        ],
    ],
    [
        'code' => 'DH0001',
        'date' => '20/11/2026',
        'status' => 'completed',
        'payment' => 'cod',
        'customer' => 'Khách hàng mẫu 1',
        'email' => 'khach1@example.com',
        'phone' => '0000000001',
        'address' => 'Địa chỉ mẫu 1',
        'note' => '',
        'items' => [
            ['product_id' => 4, 'name' => $products[4]['name'], 'price' => 350000, 'quantity' => 1],
            ['product_id' => 6, 'name' => $products[6]['name'], 'price' => 400000, 'quantity' => 1],
        ],
    ],
];
