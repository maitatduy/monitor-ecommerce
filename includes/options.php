<?php

declare(strict_types=1);

const DEMO_USER_ID = 2;

const PET_GENDERS = [
    'male' => 'Đực',
    'female' => 'Cái',
];

const PET_SIZES = [
    'small' => 'Nhỏ',
    'medium' => 'Vừa',
    'large' => 'Lớn',
];

const PET_COLORS = [
    'red' => ['label' => 'Đỏ', 'swatch' => '#ff564f'],
    'apricot' => ['label' => 'Màu mơ', 'swatch' => '#ffb672'],
    'black' => ['label' => 'Đen', 'swatch' => '#242b33'],
    'black-white' => ['label' => 'Đen trắng', 'swatch' => 'linear-gradient(90deg, #242b33 50%, #ccd1d2 50%)'],
    'silver' => ['label' => 'Bạc', 'swatch' => '#ccd1d2'],
    'tan' => ['label' => 'Nâu vàng', 'swatch' => '#fff7ce'],
    'white' => ['label' => 'Trắng', 'swatch' => '#ffffff'],
    'tricolor' => ['label' => 'Ba màu', 'swatch' => 'linear-gradient(90deg, #242b33 33%, #ffffff 33% 66%, #b87333 66%)'],
];

const PAYMENT_METHODS = [
    'cod' => 'Thanh toán khi nhận hàng',
    'bank_transfer' => 'Chuyển khoản ngân hàng',
];

const ORDER_STATUSES = [
    'pending' => 'Chờ xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
];
