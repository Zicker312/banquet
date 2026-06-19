<?php

function validate_registration(array $values, string $password): array
{
    $errors = [];

    if (!preg_match('/^[А-Яа-яЁё\s-]{6,}$/u', $values['fio'] ?? '')) {
        $errors['fio'] = 'Укажите ФИО кириллицей, минимум 6 символов.';
    }

    if (!preg_match('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $values['phone'] ?? '')) {
        $errors['phone'] = 'Телефон должен быть в формате +7(XXX)-XXX-XX-XX.';
    }

    if (!filter_var($values['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный e-mail.';
    }

    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/', $values['login'] ?? '')) {
        $errors['login'] = 'Логин: латинские буквы и цифры, минимум 6 символов.';
    }

    if (strlen($password) < 8) {
        $errors['pass'] = 'Пароль должен содержать 8 символов или больше.';
    }

    return $errors;
}

function parse_ru_date(string $date_text): ?DateTime
{
    $date = DateTime::createFromFormat('d.m.Y', $date_text);
    $errors = DateTime::getLastErrors();

    if (!$date || ($errors !== false && ($errors['warning_count'] || $errors['error_count']))) {
        return null;
    }

    return $date;
}

function validate_order_form(string $venue, ?DateTime $date, string $pay): string
{
    if (!isset(VENUE_TYPES[$venue])) {
        return 'Выберите помещение для банкета.';
    }

    if (!$date) {
        return 'Дата начала банкета должна быть в формате ДД.ММ.ГГГГ.';
    }

    if ($date < new DateTime('today')) {
        return 'Дата начала банкета не может быть в прошлом.';
    }

    if (!isset(PAYMENT_TYPES[$pay])) {
        return 'Выберите способ оплаты.';
    }

    return '';
}
