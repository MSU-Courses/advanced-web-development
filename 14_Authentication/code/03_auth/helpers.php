<?php

// Все вспомогательные функции главы в одном файле
require __DIR__ . '/../db.php';

/*
   Конфигурационные параметры:
   - REMEMBER_TOKEN_NAME - имя cookie, в котором хранится токен
   - REMEMBER_TOKEN_EXPIRATION - время жизни токена в секундах
   - REMEMBER_TOKEN_SIZE - размер токена в байтах
   - SESSION_TIMEOUT - время бездействия до завершения сессии в секундах
*/
define('REMEMBER_TOKEN_NAME', 'remember_token');
define('REMEMBER_TOKEN_EXPIRATION', 60 * 60 * 24 * 30); // 30 дней
define('REMEMBER_TOKEN_SIZE', 32);
define('SESSION_TIMEOUT', 1800); // 30 минут

const ROLE_USER = 'user';
const ROLE_ADMIN = 'admin';

/*
 * Проверяет, существует ли пользователь с заданным email.
 */
function userExists(string $email): bool {
    global $pdo;

    $stmt = $pdo->prepare("SELECT 1 FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);

    return (bool) $stmt->fetchColumn();
}

/*
 * Поиск пользователя по email. Возвращает массив или false.
 */
function findUserByEmail(string $email, array $columns = ['*']) {
    global $pdo;
    $selectFields = implode(',', $columns);
    $stmt = $pdo->prepare("SELECT {$selectFields} FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/*
 * Получить пользователя по ID. Возвращает массив или false.
 */
function findUserById(int $userId, array $columns = ['*']) {
    global $pdo;
    $selectFields = implode(',', $columns);
    $stmt = $pdo->prepare("SELECT {$selectFields} FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/*
 * Проверить, авторизован ли пользователь
 */
function isAuthenticated(): bool {
    return isset($_SESSION['user_id']);
}

/*
 * Получает текущего пользователя, кэшируя результат в пределах одного запроса.
 */
function getCurrentUser(): ?array {
    static $cachedUser = null;

    if ($cachedUser !== null) {
        return $cachedUser;
    }

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    // fetch() возвращает false, если пользователя удалили из базы
    $cachedUser = findUserById($_SESSION['user_id']) ?: null;

    return $cachedUser;
}

/*
 * Генерация уникального токена: 32 случайных байта, 64 шестнадцатеричных символа
 */
function generateRememberToken(): string {
    return bin2hex(random_bytes(REMEMBER_TOKEN_SIZE));
}

/*
 * Сохранить в базе хеш токена и срок его действия
 */
function saveRememberToken(int $userId, string $token): bool {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET remember_token_hash = ?, remember_expires_at = ? WHERE id = ?");
    return $stmt->execute([
        hash('sha256', $token),
        date('Y-m-d H:i:s', time() + REMEMBER_TOKEN_EXPIRATION),
        $userId,
    ]);
}

/*
 * Создать новый токен, сохранить его хеш в базе и сам токен в cookie
 */
function issueRememberToken(int $userId): void {
    $token = generateRememberToken();
    saveRememberToken($userId, $token);
    setcookie(REMEMBER_TOKEN_NAME, $token, time() + REMEMBER_TOKEN_EXPIRATION, '/', '', true, true);
}

/*
 * Найти пользователя по токену, срок действия которого не истёк
 */
function findUserByToken(string $token, array $columns = ['*']) {
    global $pdo;
    $selectFields = implode(',', $columns);
    $stmt = $pdo->prepare("SELECT {$selectFields} FROM users WHERE remember_token_hash = ? AND remember_expires_at > ?");
    $stmt->execute([hash('sha256', $token), date('Y-m-d H:i:s')]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/*
 * Войти по токену из cookie, если сессии нет.
 * Возвращает true, если пользователь вошёл по токену.
 */
function tryLoadUserFromToken(): bool {
   // Пользователь уже вошёл
   if (isset($_SESSION['user_id'])) {
      return false;
   }

   $token = $_COOKIE[REMEMBER_TOKEN_NAME] ?? null;

   // Токена в cookie нет
   if ($token === null) {
      return false;
   }

   $user = findUserByToken($token, ['id']);

   if (!$user) {
      // Токен неверный или устарел: удаляем cookie
      setcookie(REMEMBER_TOKEN_NAME, '', time() - 3600, '/');
      return false;
   }

   session_regenerate_id(true);
   $_SESSION['user_id'] = $user['id'];

   // Старый токен больше не действует: выдаём новый
   issueRememberToken($user['id']);

   return true;
}

/*
 * Удалить токен "Запомнить меня" из базы
 */
function clearRememberToken(int $userId): void {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET remember_token_hash = NULL, remember_expires_at = NULL WHERE id = ?");
    $stmt->execute([$userId]);
}

/*
 * Завершает сессию: удаляет токен "Запомнить меня",
 * данные сессии, cookie сессии и файл сессии на сервере.
 */
function deleteSession(): void {
   // Удаление токена "Запомнить меня" из базы и из браузера
   if (isset($_SESSION['user_id'])) {
      clearRememberToken($_SESSION['user_id']);
   }
   setcookie(REMEMBER_TOKEN_NAME, '', time() - 3600, '/');

   // Удаление всех переменных сессии
   $_SESSION = [];

   // Удаление cookie с идентификатором сессии
   $params = session_get_cookie_params();
   setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);

   // Удаление данных сессии на сервере
   session_destroy();
}

/*
 * Проверяет, есть ли у текущего пользователя указанная роль
 */
function hasRole(string $role): bool {
    $user = getCurrentUser();

    return $user !== null && $user['role'] === $role;
}

/*
 * Проверяет, есть ли у пользователя заданное право
 */
function can(string $permission): bool {
    global $pdo;

    if (!isset($_SESSION['user_id'])) {
        return false;
    }

    $userId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM user_roles ur
        INNER JOIN role_permissions rp ON ur.role_id = rp.role_id
        INNER JOIN permissions p ON rp.permission_id = p.id
        WHERE ur.user_id = :user_id AND p.name = :permission
    ");

    $stmt->execute([
        'user_id' => $userId,
        'permission' => $permission
    ]);

    return $stmt->fetchColumn() > 0;
}

/*
 * CSRF-токен текущей сессии
 */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/*
 * Проверка CSRF-токена из формы
 */
function checkCsrfToken(): void {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        header($_SERVER['SERVER_PROTOCOL'] . " 403 Forbidden");
        exit;
    }
}
