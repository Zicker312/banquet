<?php

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit();
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function current_user_id(): ?int
{
    return isset($_SESSION['user']) ? (int)$_SESSION['user'] : null;
}

function current_user_name(): string
{
    return $_SESSION['name'] ?? '';
}

function current_user_role(): string
{
    return $_SESSION['role'] ?? 'guest';
}

function is_admin(): bool
{
    return current_user_role() === 'admin';
}

function require_guest(): void
{
    if (!current_user_id()) {
        return;
    }

    redirect(is_admin() ? 'admin.php' : 'cab.php');
}

function require_user(): void
{
    if (!current_user_id() || is_admin()) {
        redirect('index.php');
    }
}

function require_admin(): void
{
    if (!current_user_id() || !is_admin()) {
        redirect('index.php');
    }
}

function login_user(array $user): void
{
    $_SESSION['user'] = $user['id'];
    $_SESSION['name'] = $user['fio'];
    $_SESSION['role'] = $user['role'];
}

function can_review_order(string $status): bool
{
    return in_array($status, ['approved', 'done'], true);
}

function format_date_ru(string $date): string
{
    return date('d.m.Y', strtotime($date));
}
