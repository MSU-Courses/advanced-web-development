<?php

require __DIR__ . '/bootstrap.php';

if (!can('delete_post')) {
    // Отправляем код ответа 403 Forbidden - доступ запрещён
    header($_SERVER['SERVER_PROTOCOL'] . " 403 Forbidden");
    exit;
}

// Если у пользователя есть право, продолжаем выполнение кода
echo "Статья удалена";
