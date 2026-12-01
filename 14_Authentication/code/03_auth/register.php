<?php

require __DIR__ . '/bootstrap.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Простая валидация
    if (empty($password) || empty($email)) {
        $errors[] = "Все поля обязательны для заполнения.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный email.";
    } elseif (userExists($email)) {
        // Проверка уникальности логина
        $errors[] = "Пользователь с таким логином уже существует.";
    }

    // Регистрация, если нет ошибок
    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Сохранение пользователя в базе данных
        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->execute([$email, $passwordHash]);

        // Перенаправление на страницу входа
        header('Location: /login.php');
        exit;
    }
}
?>

<h1>Регистрация</h1>
<?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>
<form method="post">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Пароль">
    <button type="submit">Зарегистрироваться</button>
</form>
