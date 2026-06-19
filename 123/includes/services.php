<?php

function authenticate(string $login, string $password): string
{
    $user = find_user_by_credentials($login, $password);

    if (!$user) {
        return 'Неверный логин или пароль. Проверьте данные и попробуйте снова.';
    }

    login_user($user);
    redirect($user['role'] === 'admin' ? 'admin.php' : 'cab.php');
}

function register_account(array $values, string $password): array
{
    $errors = validate_registration($values, $password);

    if ($errors) {
        return $errors;
    }

    try {
        create_user($values, $password);
        redirect('index.php?registered=1');
    } catch (PDOException $e) {
        return ['login' => 'Пользователь с таким логином или e-mail уже существует.'];
    }
}

function submit_banquet_order(int $user_id, string $venue, string $date_text, string $pay): string
{
    $date = parse_ru_date($date_text);
    $error = validate_order_form($venue, $date, $pay);

    if ($error) {
        return $error;
    }

    create_order($user_id, $venue, $date, $pay);
    redirect('cab.php');
}

function submit_review(int $user_id, int $order_id, string $text): array
{
    $order = find_user_order($order_id, $user_id);

    if (!$order || !can_review_order($order['status'])) {
        return ['', 'Отзыв можно оставить только после изменения статуса заявки администратором.'];
    }

    if (mb_strlen($text) < 10) {
        return ['', 'Отзыв должен быть не короче 10 символов.'];
    }

    try {
        create_review($order_id, $user_id, $text);
        return ['Отзыв сохранен.', ''];
    } catch (PDOException $e) {
        return ['', 'К этой заявке отзыв уже добавлен.'];
    }
}

function change_order_status(int $order_id, string $status): string
{
    if (!isset(ORDER_STATUSES[$status]) || $order_id <= 0) {
        return '';
    }

    update_order_status($order_id, $status);
    return 'Статус заявки обновлен.';
}

function get_admin_orders_page(string $filter_status, string $sort, int $page, int $per_page): array
{
    $page = max(1, $page);
    $offset = ($page - 1) * $per_page;
    $total = count_admin_orders($filter_status);
    $pages = max(1, (int)ceil($total / $per_page));
    $orders = get_admin_orders($filter_status, $sort, $per_page, $offset);

    return [
        'orders' => $orders,
        'total' => $total,
        'pages' => $pages,
        'page' => $page,
    ];
}
