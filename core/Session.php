<?php
// Загружается до любого вывода HTML на всех страницах и API-маршрутах.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

$sessionIsHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_name('rentasim_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $sessionIsHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
