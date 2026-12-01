<?php

require __DIR__ . '/bootstrap.php';

$token = $_POST['csrf_token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    // Отправляем код ответа 403 Forbidden - запрос отклонён
    header($_SERVER['SERVER_PROTOCOL'] . " 403 Forbidden");
    exit;
}

deleteSession();

header('Location: /login.php');
exit;
