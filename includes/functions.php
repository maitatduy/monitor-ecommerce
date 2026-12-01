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
