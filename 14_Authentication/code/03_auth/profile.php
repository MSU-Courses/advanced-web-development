<?php

require __DIR__ . '/bootstrap.php';

// Проверяем, авторизован ли пользователь
if (!isAuthenticated()) {
    // Если не авторизован, перенаправляем на страницу входа
    header('Location: /login.php');
    exit;
}

// Если авторизован, продолжаем выполнение кода
echo "Личный кабинет пользователя с id = " . (int) $_SESSION['user_id'];
