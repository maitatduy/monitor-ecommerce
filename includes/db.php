<?php

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $config = require __DIR__ . '/config.php';
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $config['db_host'],
            $config['db_port'],
            $config['db_name']
        );

        $pdo = new PDO($dsn, $config['db_user'], $config['db_password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    }

    return $pdo;
}

function run_query(string $sql, array $params = []): PDOStatement
{
    $statement = db()->prepare($sql);

    foreach ($params as $name => $value) {
        $type = match (true) {
            is_int($value) => PDO::PARAM_INT,
            $value === null => PDO::PARAM_NULL,
            default => PDO::PARAM_STR,
        };
        $statement->bindValue($name, $value, $type);
    }

    $statement->execute();

    return $statement;
}

function fetch_all(string $sql, array $params = []): array
{
    return run_query($sql, $params)->fetchAll();
}

function fetch_one(string $sql, array $params = []): ?array
{
    $row = run_query($sql, $params)->fetch();

    return $row === false ? null : $row;
}

function fetch_count(string $sql, array $params = []): int
{
    return (int) run_query($sql, $params)->fetchColumn();
}
