<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function pullFlash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function currentUser(): ?array
{
    static $cached = false;
    if ($cached !== false) {
        return $cached;
    }
    if (empty($_SESSION['user_id'])) {
        $cached = null;
        return null;
    }
    $stmt = db()->prepare('SELECT id, full_name, email, role, card_number FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int)$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user) {
        unset($_SESSION['user_id']);
        $cached = null;
        return null;
    }
    $cached = $user;
    return $cached;
}

function isAdmin(): bool
{
    $user = currentUser();
    return $user !== null && $user['role'] === 'admin';
}

function requireLogin(): array
{
    $user = currentUser();
    if (!$user) {
        setFlash('error', 'Для выполнения действия необходимо войти в систему.');
        header('Location: /index.php?auth=login');
        exit;
    }
    return $user;
}

function requireAdmin(): array
{
    $user = requireLogin();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        setFlash('error', 'Раздел доступен только администратору библиотеки.');
        header('Location: /index.php');
        exit;
    }
    return $user;
}

function getInitials(string $fullName, string $role = 'reader'): string
{
    if ($role === 'admin' && mb_strtolower(trim($fullName)) === 'администратор') {
        return 'АД';
    }
    $parts = preg_split('/\s+/u', trim($fullName)) ?: [];
    if (count($parts) >= 2) {
        return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
    }
    return mb_strtoupper(mb_substr(trim($fullName), 0, 2));
}

function getUserOverdueCount(int $userId): int
{
    $stmt = db()->prepare(
        "SELECT COUNT(*) FROM loans
         WHERE user_id = :uid AND status = 'active' AND due_at < CURDATE()"
    );
    $stmt->execute([':uid' => $userId]);
    return (int)$stmt->fetchColumn();
}

function getTotalOverdueCount(): int
{
    $stmt = db()->query(
        "SELECT COUNT(*) FROM loans WHERE status = 'active' AND due_at < CURDATE()"
    );
    return (int)$stmt->fetchColumn();
}

function formatDateRu(?string $dateStr): string
{
    if (!$dateStr) {
        return '—';
    }
    $ts = strtotime($dateStr);
    return $ts ? date('d.m.Y', $ts) : $dateStr;
}

function calcOverdueDays(string $dueAt): int
{
    $due = new DateTimeImmutable($dueAt);
    $today = new DateTimeImmutable(date('Y-m-d'));
    if ($today <= $due) {
        return 0;
    }
    return (int)$due->diff($today)->days;
}
