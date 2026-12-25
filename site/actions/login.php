<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Ошибка проверки безопасности формы. Повторите вход.');
    header('Location: /index.php?auth=login');
    exit;
}

$email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
$password = (string)($_POST['password'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    setFlash('error', 'Введите корректный email и пароль.');
    header('Location: /index.php?auth=login');
    exit;
}

$stmt = db()->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    setFlash('error', 'Неверный email или пароль.');
    header('Location: /index.php?auth=login');
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['user_role'] = $user['role'];

setFlash('success', 'Добро пожаловать, ' . $user['full_name'] . '.');
header('Location: ' . ($user['role'] === 'admin' ? '/admin.php' : '/index.php'));
exit;
