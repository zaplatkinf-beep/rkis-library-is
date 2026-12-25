<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    header('Location: /admin.php');
    exit;
}

$loanId = (int)($_POST['loan_id'] ?? 0);
if ($loanId <= 0) {
    header('Location: /admin.php');
    exit;
}

$pdo = db();
try {
    $pdo->beginTransaction();

    $st = $pdo->prepare("SELECT id, book_id FROM loans WHERE id = :id AND status = 'active' FOR UPDATE");
    $st->execute([':id' => $loanId]);
    $loan = $st->fetch();

    if (!$loan) {
        $pdo->rollBack();
        setFlash('error', 'Запись о выдаче не найдена или книга уже возвращена.');
        header('Location: /admin.php');
        exit;
    }

    $pdo->prepare("UPDATE loans SET status = 'returned', returned_at = CURDATE() WHERE id = :id")
        ->execute([':id' => $loanId]);

    $pdo->prepare("UPDATE books SET status = 'available' WHERE id = :bid")
        ->execute([':bid' => (int)$loan['book_id']]);

    $pdo->commit();
    setFlash('success', 'Возврат книги подтверждён. Издание снова доступно в каталоге.');
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    setFlash('error', 'Не удалось оформить возврат книги.');
}

header('Location: /admin.php');
exit;
