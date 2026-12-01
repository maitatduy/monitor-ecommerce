<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

set_exception_handler(function (Throwable $exception): void {
    error_log(sprintf(
        '%s: %s in %s:%d',
        $exception::class,
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    ));

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }

    echo '<!doctype html><html lang="vi"><meta charset="utf-8"><title>Lỗi hệ thống</title>'
        . '<h1>Hệ thống đang gặp lỗi</h1><p>Vui lòng thử lại sau.</p></html>';
});

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function format_price(int $price): string
{
    return number_format($price, 0, ',', '.') . ' VND';
}

function format_date(string $date): string
{
    return (new DateTimeImmutable($date))->format('d/m/Y');
}

function image_url(string $folder, ?string $image): string
{
    return $image === null ? 'assets/images/placeholder.svg' : "assets/images/$folder/$image";
}

function order_total(array $order): int
{
    $total = 0;

    foreach ($order['items'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    return $total;
}

function get_number(string $name, int $min = 1): ?int
{
    $value = filter_input(INPUT_GET, $name, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min, 'max_range' => 4294967295],
    ]);

    return is_int($value) ? $value : null;
}

function get_text(string $name): string
{
    $value = filter_input(INPUT_GET, $name);

    return is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim($value) : '';
}

function post_text(string $name): string
{
    $value = $_POST[$name] ?? null;

    return is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim($value) : '';
}

function post_password(string $name): string
{
    $value = $_POST[$name] ?? null;

    return is_string($value) && !str_contains($value, "\0") && mb_check_encoding($value, 'UTF-8') ? $value : '';
}

function get_choices(string $name, array $allowed): array
{
    $values = filter_input(INPUT_GET, $name, FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);

    if (!is_array($values)) {
        return [];
    }

    return array_values(array_intersect($allowed, array_filter($values, 'is_string')));
}

function show_error(int $status, string $title, string $message): never
{
    http_response_code($status);
    $page_title = $title . ' - Monito';
    $page_description = $message;
    $page_styles = ['shop.css'];

    require __DIR__ . '/partials/error.php';
    exit;
}

function show_not_found(string $message): never
{
    show_error(404, 'Không tìm thấy', $message);
}

function require_id(): int
{
    return get_number('id') ?? show_error(400, 'Đường dẫn không hợp lệ', 'Mã trong đường dẫn không hợp lệ.');
}
