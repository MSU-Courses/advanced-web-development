<?php

// Подключается в начале каждой страницы примера
require __DIR__ . '/helpers.php';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    // 'secure' => true, // включить, когда сайт работает по HTTPS
]);
session_start();

// Завершение сессии после 30 минут бездействия
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
   deleteSession();
   header('Location: /login.php');
   exit;
}

$_SESSION['last_activity'] = time(); // Обновляем время активности

tryLoadUserFromToken(); // Загрузка пользователя по токену, если сессия не установлена
