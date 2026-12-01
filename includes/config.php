<?php

declare(strict_types=1);

function config(string $name, string $default): string
{
    $value = getenv($name);

    return $value === false ? $default : $value;
}

return [
    'db_host' => config('DB_HOST', '127.0.0.1'),
    'db_port' => config('DB_PORT', '3306'),
    'db_name' => config('DB_NAME', 'monito'),
    'db_user' => config('DB_USER', 'root'),
    'db_password' => config('DB_PASSWORD', ''),
];
