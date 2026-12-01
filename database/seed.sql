SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO users (id, full_name, email, password_hash, phone, address, role, created_at) VALUES
    (1, 'Quản trị viên mẫu', 'admin@example.com', '!', NULL, NULL, 'admin', '2026-11-01 09:00:00'),
    (2, 'Khách hàng mẫu 1', 'khach1@example.com', '!', '0000000001', 'Địa chỉ mẫu 1', 'customer', '2026-11-15 09:00:00'),
    (3, 'Khách hàng mẫu 2', 'khach2@example.com', '!', NULL, NULL, 'customer', '2026-11-22 09:00:00'),
    (4, 'Khách hàng mẫu 3', 'khach3@example.com', '!', NULL, NULL, 'customer', '2026-11-26 09:00:00');

INSERT INTO categories (id, name, type) VALUES
    (1, 'Chó nhỏ', 'pet'),
    (2, 'Chó lớn', 'pet'),
    (3, 'Thức ăn cho chó', 'product'),
    (4, 'Thức ăn cho mèo', 'product'),
    (5, 'Đồ chơi', 'product'),
    (6, 'Trang phục', 'product');

INSERT INTO brands (id, name, image, image_width, image_height) VALUES
    (1, 'Sheba', 'sheba.webp', 88, 64),
    (2, 'Whiskas', 'whiskas.webp', 114, 114),
    (3, 'Bakers', 'bakers.webp', 104, 46),
    (4, 'Felix', 'felix.webp', 92, 64),
    (5, 'Good Boy', 'good-boy.webp', 92, 92),
    (6, 'Butcher''s', 'butchers.webp', 130, 56),
    (7, 'Pedigree', 'pedigree.webp', 116, 72);

INSERT INTO pets (id, category_id, code, name, gender, age, size, color, price, location, is_vaccinated, is_dewormed, is_certified, has_microchip, description, image, image_alt, created_at) VALUES
    (1, 1, 'MO231', 'Pomeranian trắng', 'male', '2 tháng', 'small', 'white', 6900000, NULL, 0, 0, 0, 0, NULL, 'pomeranian-white.webp', 'Chó Pomeranian trắng trong chiếc hộp màu cam', '2026-12-01 20:00:00'),
    (2, 1, 'MO502', 'Poodle Tiny vàng', 'female', '2 tháng', 'small', 'apricot', 3900000, NULL, 0, 0, 0, 0, NULL, 'poodle-yellow.webp', 'Chó Poodle Tiny vàng đeo vòng hoa', '2026-12-01 19:00:00'),
    (3, 1, 'MO102', 'Poodle Tiny nâu đỏ', 'male', '2 tháng', 'small', 'red', 4000000, NULL, 0, 0, 0, 0, NULL, 'poodle-sepia.webp', 'Chó Poodle Tiny nâu đỏ trên thảm lông', '2026-12-01 18:00:00'),
    (4, 2, 'MO512', 'Alaskan Malamute xám', 'male', '2 tháng', 'large', 'silver', 8900000, NULL, 0, 0, 0, 0, NULL, 'alaskan-grey.webp', 'Chó Alaskan Malamute xám trắng đang thè lưỡi', '2026-12-01 17:00:00'),
    (5, NULL, 'MO231', 'Pembroke Corgi kem', 'male', '2 tháng', 'medium', 'tan', 7900000, NULL, 0, 0, 0, 0, NULL, 'corgi-cream.webp', 'Chó Pembroke Corgi màu kem', '2026-12-01 16:00:00'),
    (6, NULL, 'MO502', 'Pembroke Corgi ba màu', 'female', '2 tháng', 'medium', 'tricolor', 9000000, NULL, 0, 0, 0, 0, NULL, 'corgi-tricolor.webp', 'Chó Pembroke Corgi ba màu', '2026-12-01 15:00:00'),
    (7, 1, 'MO231', 'Pomeranian trắng', 'female', '2 tháng', 'small', 'white', 6500000, NULL, 0, 0, 0, 0, NULL, 'pomeranian-brown-white.webp', 'Chó Pomeranian trắng pha nâu', '2026-12-01 14:00:00'),
    (8, 1, 'MO512', 'Poodle Tiny bò sữa', 'male', '2 tháng', 'small', 'black-white', 5000000, NULL, 0, 0, 0, 0, NULL, 'poodle-dairy-cow.webp', 'Chó Poodle Tiny lông đen trắng', '2026-12-01 13:00:00'),
    (9, 2, '1000078', 'Shiba Inu Sepia', 'female', '2 tháng', 'small', 'apricot', 34000000, 'Việt Nam', 1, 1, 1, 1, 'Thể trạng tốt.\nCó giấy chứng nhận MKA và microchip.\nBố thuộc dòng chó từng đạt giải.', NULL, NULL, '2022-10-12 09:00:00');

INSERT INTO products (id, category_id, brand_id, name, size, price, gift, image, image_alt, image_scale, created_at) VALUES
    (1, 3, NULL, 'Thức ăn Reflex Plus vị cá hồi cho mèo trưởng thành', '385g', 140000, 'Tặng đồ chơi và bình lắc', 'zealandia-salmon.webp', 'Lon thức ăn Zealandia vị cá hồi', 0.8409, '2026-12-01 20:00:00'),
    (2, 4, NULL, 'Thức ăn Reflex Plus vị cá hồi cho mèo trưởng thành', '1,5kg', 165000, 'Tặng đồ chơi và bình lắc', 'reflex-salmon.webp', 'Túi thức ăn cho mèo Reflex Plus vị cá hồi', 0.9015, '2026-12-01 19:00:00'),
    (3, 5, NULL, 'Bóng cào móng quấn dây sisal cho mèo con', NULL, 1100000, 'Tặng thức ăn cho mèo', 'scratching-ball.webp', 'Mèo con nằm dưới quả bóng cào móng', 1, '2026-12-01 18:00:00'),
    (4, 5, NULL, 'Ổ nằm ấm áp cho mèo', NULL, 410000, 'Tặng thức ăn cho mèo', 'warm-nest.webp', 'Mèo ngủ trong ổ bông màu xám trắng', 1, '2026-12-01 17:00:00'),
    (5, 3, NULL, 'NaturVet Omega-Gold bổ sung dầu cá hồi cho chó', '385g', 350000, 'Tặng đồ chơi và bình lắc', 'omega-gold.webp', 'Hộp NaturVet Omega-Gold bổ sung dầu cá hồi', 0.7652, '2026-12-01 16:00:00'),
    (6, 6, NULL, 'Trang phục cao bồi cưỡi ngựa cho thú cưng', '1,5kg', 500000, 'Tặng đồ chơi và bình lắc', 'cowboy-costume.webp', 'Chó Corgi mặc trang phục có hình cao bồi trên lưng', 1, '2026-12-01 15:00:00'),
    (7, 6, NULL, 'Băng đô hình đùi gà cho thú cưng', NULL, 400000, 'Tặng thức ăn cho mèo', 'drumstick-headband.webp', 'Mèo trắng đeo băng đô hình đùi gà', 1, '2026-12-01 14:00:00'),
    (8, 5, NULL, 'Thú nhồi bông cho thú cưng', NULL, 250000, 'Tặng thức ăn và bình lắc', 'plush-squid.webp', 'Đồ chơi mực nhồi bông màu hồng', 1, '2026-12-01 13:00:00');

INSERT INTO posts (id, title, excerpt, content, image, status, created_at) VALUES
    (1, 'Pomeranian là giống chó gì? Cách nhận biết chó Pomeranian', 'Pomeranian là giống chó nhỏ, có bộ lông dày và tính cách lanh lợi.', 'Pomeranian là giống chó nhỏ, thường được nhận biết nhờ bộ lông dày, tai dựng và đuôi cong trên lưng.\n\nKhi chọn một bé Pomeranian, bạn nên hỏi về nguồn gốc, tình trạng sức khỏe và lịch tiêm phòng. Bộ lông của bé cũng cần được chải thường xuyên.', 'pomeranian.webp', 'published', '2026-11-28 09:00:00'),
    (2, 'Chế độ ăn cho chó mà bạn cần biết', 'Khẩu phần ăn nên phù hợp với tuổi, cân nặng và tình trạng sức khỏe của chó.', 'Nhu cầu ăn uống của chó thay đổi theo tuổi, cân nặng, mức vận động và tình trạng sức khỏe.\n\nBạn nên đổi thức ăn từ từ và luôn chuẩn bị nước sạch. Nếu bé bỏ ăn hoặc có dấu hiệu bất thường, hãy hỏi bác sĩ thú y.', NULL, 'published', '2026-11-25 09:00:00'),
    (3, 'Vì sao chó cắn phá đồ đạc và cách phòng tránh', 'Chó có thể cắn đồ khi mọc răng, buồn chán hoặc cần vận động nhiều hơn.', 'Chó có thể cắn phá đồ đạc khi mọc răng, buồn chán, căng thẳng hoặc chưa được vận động đủ.\n\nHãy cất những đồ dễ gây nguy hiểm, chuẩn bị đồ chơi phù hợp và dành thời gian chơi cùng bé. Nếu tình trạng kéo dài, bạn nên hỏi bác sĩ thú y hoặc người huấn luyện.', NULL, 'published', '2026-11-20 09:00:00');

INSERT INTO contacts (id, full_name, email, subject, message, status, created_at) VALUES
    (1, 'Khách hàng mẫu 1', 'khach1@example.com', 'Hỏi về Poodle Tiny', 'Mình muốn biết thêm thông tin về bé Poodle Tiny màu vàng.', 'new', '2026-12-01 09:00:00'),
    (2, 'Khách hàng mẫu 2', 'khach2@example.com', 'Thức ăn cho mèo', 'Cửa hàng còn thức ăn Reflex Plus loại 1,5kg không?', 'new', '2026-11-30 09:00:00'),
    (3, 'Khách hàng mẫu 3', 'khach3@example.com', 'Giấy chứng nhận', 'Mình muốn hỏi về giấy chứng nhận của thú cưng.', 'replied', '2026-11-28 09:00:00');

INSERT INTO subscribers (id, email, created_at) VALUES
    (1, 'nhantin1@example.com', '2026-12-01 09:00:00'),
    (2, 'nhantin2@example.com', '2026-11-29 09:00:00'),
    (3, 'nhantin3@example.com', '2026-11-27 09:00:00'),
    (4, 'nhantin4@example.com', '2026-11-24 09:00:00');

INSERT INTO orders (id, user_id, code, customer_name, email, phone, address, note, payment_method, status, created_at) VALUES
    (1, 2, 'DH0001', 'Khách hàng mẫu 1', 'khach1@example.com', '0000000001', 'Địa chỉ mẫu 1', NULL, 'cod', 'completed', '2026-11-20 09:00:00'),
    (2, 2, 'DH0002', 'Khách hàng mẫu 1', 'khach1@example.com', '0000000001', 'Địa chỉ mẫu 1', 'Gọi trước khi giao.', 'bank_transfer', 'shipping', '2026-11-29 09:00:00'),
    (3, 2, 'DH0003', 'Khách hàng mẫu 1', 'khach1@example.com', '0000000001', 'Địa chỉ mẫu 1', NULL, 'cod', 'pending', '2026-12-01 09:00:00');

INSERT INTO order_items (id, order_id, product_id, product_name, price, quantity) VALUES
    (1, 1, 5, 'NaturVet Omega-Gold bổ sung dầu cá hồi cho chó', 350000, 1),
    (2, 1, 7, 'Băng đô hình đùi gà cho thú cưng', 400000, 1),
    (3, 2, 4, 'Ổ nằm ấm áp cho mèo', 410000, 1),
    (4, 3, 2, 'Thức ăn Reflex Plus vị cá hồi cho mèo trưởng thành', 165000, 2),
    (5, 3, 8, 'Thú nhồi bông cho thú cưng', 250000, 1);

COMMIT;
