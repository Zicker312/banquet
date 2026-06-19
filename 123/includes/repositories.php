<?php

function find_user_by_credentials(string $login, string $password): ?array
{
    $stmt = db()->prepare("SELECT * FROM users WHERE login=? AND pass=?");
    $stmt->execute([$login, md5($password)]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function create_user(array $values, string $password): void
{
    $stmt = db()->prepare(
        "INSERT INTO users (fio,phone,email,login,pass) VALUES(?,?,?,?,?)"
    );
    $stmt->execute([
        $values['fio'],
        $values['phone'],
        $values['email'],
        $values['login'],
        md5($password)
    ]);
}

function create_order(int $user_id, string $venue, DateTime $date, string $pay): void
{
    $stmt = db()->prepare("INSERT INTO orders (user_id,venue,banquet_date,pay) VALUES(?,?,?,?)");
    $stmt->execute([$user_id, $venue, $date->format('Y-m-d'), $pay]);
}

function get_user_orders(int $user_id): array
{
    $stmt = db()->prepare("
        SELECT o.*, r.text AS review_text
        FROM orders o
        LEFT JOIN reviews r ON r.order_id = o.id
        WHERE o.user_id=?
        ORDER BY o.id DESC
    ");
    $stmt->execute([$user_id]);

    return $stmt->fetchAll();
}

function find_user_order(int $order_id, int $user_id): ?array
{
    $stmt = db()->prepare("SELECT id, status FROM orders WHERE id=? AND user_id=?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();

    return $order ?: null;
}

function create_review(int $order_id, int $user_id, string $text): void
{
    $stmt = db()->prepare("INSERT INTO reviews (order_id,user_id,text) VALUES(?,?,?)");
    $stmt->execute([$order_id, $user_id, $text]);
}

function update_order_status(int $order_id, string $status): void
{
    $stmt = db()->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status, $order_id]);
}

function count_admin_orders(string $status): int
{
    $where = '';
    $params = [];

    if ($status && isset(ORDER_STATUSES[$status])) {
        $where = 'WHERE o.status = ?';
        $params[] = $status;
    }

    $stmt = db()->prepare("SELECT COUNT(*) FROM orders o JOIN users u ON o.user_id = u.id $where");
    $stmt->execute($params);

    return (int)$stmt->fetchColumn();
}

function get_admin_orders(string $status, string $sort, int $limit, int $offset): array
{
    $where = '';
    $params = [];

    if ($status && isset(ORDER_STATUSES[$status])) {
        $where = 'WHERE o.status = ?';
        $params[] = $status;
    }

    $order_sql = ADMIN_SORT_OPTIONS[$sort] ?? ADMIN_SORT_OPTIONS['newest'];
    $stmt = db()->prepare("
        SELECT o.*, u.fio, u.phone, u.email
        FROM orders o
        JOIN users u ON o.user_id = u.id
        $where
        ORDER BY $order_sql
        LIMIT $limit OFFSET $offset
    ");
    $stmt->execute($params);

    return $stmt->fetchAll();
}
