<?php

function db(): PDO
{
    static $db = null;

    if ($db instanceof PDO) {
        return $db;
    }

    try {
        $db = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS
        );
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $db;
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Ошибка подключения к базе данных. Запустите MySQL и импортируйте файл database.sql. Проверьте логин, пароль и название базы в includes/config.php.');
    }
}
