<?php

declare(strict_types=1);

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function format_price(int $price): string
{
    return number_format($price, 0, ',', '.') . ' VND';
}

function order_total(array $order): int
{
    $total = 0;

    foreach ($order['items'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    return $total;
}

function get_id(): ?int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    return is_int($id) ? $id : null;
}

function get_text(string $name): string
{
    $value = filter_input(INPUT_GET, $name);

    return is_string($value) ? trim($value) : '';
}

function show_not_found(string $message): never
{
    http_response_code(404);
    $page_title = 'Không tìm thấy - Monito';
    $page_description = $message;
    $page_styles = ['shop.css'];

    require __DIR__ . '/partials/not-found.php';
    exit;
}
