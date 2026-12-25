<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    header('Location: /index.php');
    exit;
}

$bookId = (int)($_POST['book_id'] ?? 0);
if ($bookId > 0) {
    $stmt = db()->prepare('DELETE FROM books WHERE id = :id');
    $stmt->execute([':id' => $bookId]);
    setFlash('success', 'Книга удалена из каталога.');
}

header('Location: /index.php');
exit;
