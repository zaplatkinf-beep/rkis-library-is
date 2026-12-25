<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Ошибка проверки безопасности формы.');
    header('Location: /index.php?auth=register');
    exit;
}

$fullName = trim((string)($_POST['full_name'] ?? ''));
$email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
$password = (string)($_POST['password'] ?? '');
$passwordConfirm = (string)($_POST['password_confirm'] ?? '');

if (mb_strlen($fullName) < 3) {
    setFlash('error', 'Укажите фамилию и имя длиной не менее 3 символов.');
    header('Location: /index.php?auth=register');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlash('error', 'Укажите корректный адрес электронной почты.');
    header('Location: /index.php?auth=register');
    exit;
}

if (mb_strlen($password) < 6) {
    setFlash('error', 'Пароль должен содержать не менее 6 символов.');
    header('Location: /index.php?auth=register');
    exit;
}

if ($password !== $passwordConfirm) {
    setFlash('error', 'Введённые пароли не совпадают.');
    header('Location: /index.php?auth=register');
    exit;
}

$check = db()->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$check->execute([':email' => $email]);
if ($check->fetch()) {
    setFlash('error', 'Читатель с таким email уже зарегистрирован.');
    header('Location: /index.php?auth=register');
    exit;
}

$maxCard = (int)db()->query("SELECT COALESCE(MAX(CAST(card_number AS UNSIGNED)), 12347) FROM users WHERE role = 'reader'")->fetchColumn();
$nextCard = (string)($maxCard + 1);

$stmt = db()->prepare(
    'INSERT INTO users (full_name, email, password_hash, role, card_number)
     VALUES (:name, :email, :hash, :role, :card)'
);
$stmt->execute([
    ':name' => $fullName,
    ':email' => $email,
    ':hash' => password_hash($password, PASSWORD_DEFAULT),
    ':role' => 'reader',
    ':card' => $nextCard,
]);

session_regenerate_id(true);
$_SESSION['user_id'] = (int)db()->lastInsertId();
$_SESSION['user_role'] = 'reader';

setFlash('success', 'Регистрация выполнена. Вам присвоен читательский билет №' . $nextCard . '.');
header('Location: /index.php');
exit;
