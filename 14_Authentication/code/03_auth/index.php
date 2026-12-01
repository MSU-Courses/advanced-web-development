<?php

require __DIR__ . '/bootstrap.php';

$user = getCurrentUser();
?>

<?php if ($user): ?>
    <div>
        <p>Добро пожаловать, <?= htmlspecialchars($user['email']) ?>!</p>
        <form method="post" action="/logout.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
            <button type="submit">Выйти</button>
        </form>
    </div>
<?php else: ?>
    <p><a href="/login.php">Войти</a> или <a href="/register.php">зарегистрироваться</a></p>
<?php endif; ?>
