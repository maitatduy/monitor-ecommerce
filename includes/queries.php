<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/options.php';

const PRICE_SORTS = [
    'price_asc' => 'price ASC, id ASC',
    'price_desc' => 'price DESC, id ASC',
];

function pet_conditions(array $filters): array
{
    $conditions = [];
    $params = [];

    foreach (['gender', 'color', 'size'] as $column) {
        $placeholders = [];

        foreach ($filters[$column] ?? [] as $index => $value) {
            $name = $column . $index;
            $placeholders[] = ':' . $name;
            $params[$name] = $value;
        }

        if ($placeholders !== []) {
            $conditions[] = $column . ' IN (' . implode(', ', $placeholders) . ')';
        }
    }

    if (($filters['min_price'] ?? null) !== null) {
        $conditions[] = 'price >= :min_price';
        $params['min_price'] = $filters['min_price'];
    }

    if (($filters['max_price'] ?? null) !== null) {
        $conditions[] = 'price <= :max_price';
        $params['max_price'] = $filters['max_price'];
    }

    $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

    return [$where, $params];
}

function count_pets(array $filters = []): int
{
    [$where, $params] = pet_conditions($filters);

    return fetch_count('SELECT COUNT(*) FROM pets' . $where, $params);
}

function get_pets(array $filters = [], string $sort = '', int $limit = 1000, int $offset = 0): array
{
    [$where, $params] = pet_conditions($filters);
    $order = PRICE_SORTS[$sort] ?? 'created_at DESC, id DESC';
    $params['limit'] = $limit;
    $params['offset'] = $offset;

    return fetch_all("SELECT * FROM pets$where ORDER BY $order LIMIT :limit OFFSET :offset", $params);
}

function get_pet(int $id): ?array
{
    return fetch_one(
        'SELECT pets.*, categories.name AS category_name
        FROM pets
        LEFT JOIN categories ON categories.id = pets.category_id
        WHERE pets.id = :id',
        ['id' => $id]
    );
}

function get_pet_images(int $pet_id): array
{
    return fetch_all(
        'SELECT image, image_alt FROM pet_images WHERE pet_id = :pet_id ORDER BY sort_order, id',
        ['pet_id' => $pet_id]
    );
}

function get_related_pets(int $pet_id): array
{
    return fetch_all('SELECT * FROM pets WHERE id <> :id ORDER BY created_at DESC, id DESC LIMIT 4', ['id' => $pet_id]);
}

function get_products(string $keyword = '', ?int $category_id = null, string $sort = ''): array
{
    $conditions = [];
    $params = [];

    if ($keyword !== '') {
        $conditions[] = 'products.name LIKE :keyword';
        $params['keyword'] = '%' . addcslashes($keyword, '\\%_') . '%';
    }

    if ($category_id !== null) {
        $conditions[] = 'products.category_id = :category_id';
        $params['category_id'] = $category_id;
    }

    $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
    $order = PRICE_SORTS[$sort] ?? 'products.created_at DESC, products.id DESC';

    return fetch_all(
        "SELECT products.*, categories.name AS category
        FROM products
        JOIN categories ON categories.id = products.category_id
        $where
        ORDER BY $order",
        $params
    );
}

function get_product(int $id): ?array
{
    return fetch_one(
        'SELECT products.*, categories.name AS category
        FROM products
        JOIN categories ON categories.id = products.category_id
        WHERE products.id = :id',
        ['id' => $id]
    );
}

function get_related_products(int $product_id): array
{
    return fetch_all(
        'SELECT products.*, categories.name AS category
        FROM products
        JOIN categories ON categories.id = products.category_id
        WHERE products.id <> :id
        ORDER BY products.created_at DESC, products.id DESC
        LIMIT 4',
        ['id' => $product_id]
    );
}

function get_categories(?string $type = null): array
{
    if ($type === null) {
        return fetch_all('SELECT * FROM categories ORDER BY id');
    }

    return fetch_all('SELECT * FROM categories WHERE type = :type ORDER BY id', ['type' => $type]);
}

function get_brands(): array
{
    return fetch_all('SELECT * FROM brands ORDER BY id');
}

function get_published_posts(int $limit = 1000): array
{
    return fetch_all(
        "SELECT * FROM posts WHERE status = 'published' ORDER BY created_at DESC, id DESC LIMIT :limit",
        ['limit' => $limit]
    );
}

function get_published_post(int $id): ?array
{
    return fetch_one("SELECT * FROM posts WHERE id = :id AND status = 'published'", ['id' => $id]);
}

function get_orders(?int $user_id = null): array
{
    $where = $user_id === null ? '' : 'WHERE orders.user_id = :user_id';
    $params = $user_id === null ? [] : ['user_id' => $user_id];

    return fetch_all(
        "SELECT orders.*, COUNT(order_items.id) AS item_count,
            CAST(COALESCE(SUM(order_items.price * order_items.quantity), 0) AS SIGNED) AS total
        FROM orders
        LEFT JOIN order_items ON order_items.order_id = orders.id
        $where
        GROUP BY orders.id
        ORDER BY orders.created_at DESC, orders.id DESC",
        $params
    );
}

function get_order(int $id, ?int $user_id = null): ?array
{
    $sql = 'SELECT * FROM orders WHERE id = :id';
    $params = ['id' => $id];

    if ($user_id !== null) {
        $sql .= ' AND user_id = :user_id';
        $params['user_id'] = $user_id;
    }

    $order = fetch_one($sql, $params);

    if ($order === null) {
        return null;
    }

    $order['items'] = fetch_all(
        'SELECT order_items.*, products.image
        FROM order_items
        LEFT JOIN products ON products.id = order_items.product_id
        WHERE order_items.order_id = :order_id
        ORDER BY order_items.id',
        ['order_id' => $id]
    );

    return $order;
}
