<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/validators.php';
require_once __DIR__ . '/repositories.php';
require_once __DIR__ . '/services.php';
require_once __DIR__ . '/view.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
