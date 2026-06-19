<?php

const APP_NAME = 'Банкетам.Нет';

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'banketam_net';
const DB_USER = 'root';
const DB_PASS = '';

const ORDER_STATUSES = [
    'new' => 'Новая',
    'approved' => 'Банкет назначен',
    'done' => 'Банкет завершен',
];

const VENUE_TYPES = [
    'hall' => 'Зал',
    'restaurant' => 'Ресторан',
    'summer_terrace' => 'Летняя веранда',
    'closed_terrace' => 'Закрытая веранда',
];

const PAYMENT_TYPES = [
    'cash' => 'Наличные',
    'card' => 'Банковская карта',
    'transfer' => 'Безналичный перевод',
];

const ADMIN_SORT_OPTIONS = [
    'newest' => 'o.id DESC',
    'oldest' => 'o.id ASC',
    'date' => 'o.banquet_date ASC',
    'fio' => 'u.fio ASC',
];
