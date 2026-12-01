<?php

// На каждой странице, где нужна сессия:
session_start();

// Запись значения в сессию (например, имя пользователя):
if (isset($_POST['username'])) {
    $_SESSION['username'] = $_POST['username'];
}

// Чтение значения из сессии:
if (isset($_SESSION['username'])) {
    echo "Вы вошли как " . htmlspecialchars($_SESSION['username']);
}
?>

<form method="post">
    <input type="text" name="username" placeholder="Имя">
    <button type="submit">Сохранить в сессии</button>
</form>
