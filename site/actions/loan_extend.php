<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    header('Location: /admin.php');
    exit;
}

$loanId = (int)($_POST['loan_id'] ?? 0);
$days = (int)($_POST['days'] ?? 14);

if ($loanId <= 0 || $days < 1 || $days > 90) {
    setFlash('error', 'Укажите корректное количество дней продления от 1 до 90.');
    header('Location: /admin.php');
    exit;
}

$stmt = db()->prepare(
    "UPDATE loans
     SET due_at = DATE_ADD(GREATEST(due_at, CURDATE()), INTERVAL :days DAY)
     WHERE id = :id AND status = 'active'"
);
$stmt->execute([':days' => $days, ':id' => $loanId]);

if ($stmt->rowCount() > 0) {
    setFlash('success', 'Срок чтения книги продлён на ' . $days . ' дн.');
} else {
    setFlash('error', 'Активная выдача не найдена.');
}

header('Location: /admin.php');
exit;
