<?php

require __DIR__ . '/bootstrap.php';

if (!hasRole(ROLE_ADMIN)) {
    // Отправляем код ответа 403 Forbidden - доступ запрещён
    header($_SERVER['SERVER_PROTOCOL'] . " 403 Forbidden");
    exit;
}

// Если у пользователя есть роль, продолжаем выполнение кода
echo "Панель администратора";
