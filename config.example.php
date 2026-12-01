<?php
require_once __DIR__ . '/core/Session.php';

ini_set('log_errors', '1');
ini_set('display_errors', '0');

// Заполните значения и сохраните этот файл как config.php.
define('DB_HOST', 'MySQL-8.0');
define('DB_NAME', 'sim_rent_db');
define('DB_USER', 'rentasim_app');
define('DB_PASS', 'CHANGE_ME');
define('DB_CHARSET', 'utf8mb4');

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    error_log('Ошибка подключения к базе данных.');
    http_response_code(500);
    exit('Сервис временно недоступен.');
}
