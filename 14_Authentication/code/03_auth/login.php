<?php

require __DIR__ . '/bootstrap.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    // Поиск пользователя: нужны только id и хеш пароля
    $user = findUserByEmail($email, ['id', 'password']);

    // Проверка логина и пароля
    if (!$user || !password_verify($password, $user['password'])) {
       $errors[] = "Неверный логин или пароль";
    }

    if (empty($errors)) {
       // Новый идентификатор сессии после входа
       session_regenerate_id(true);
       $_SESSION['user_id'] = $user['id'];

       // Если пользователь выбрал "Запомнить меня"
       if ($remember) {
          issueRememberToken($user['id']);
       }

       header("Location: /");
       exit;
    }
}
?>

<h1>Вход</h1>
<?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>
<form method="post">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Пароль">
    <label><input type="checkbox" name="remember"> Запомнить меня</label>
    <button type="submit">Войти</button>
</form>
