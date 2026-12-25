<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$admin = requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    header('Location: /admin.php');
    exit;
}

$userId = (int)($_POST['user_id'] ?? 0);
$bookId = (int)($_POST['book_id'] ?? 0);
$requestId = (int)($_POST['request_id'] ?? 0);
$days = max(1, min(90, (int)($_POST['days'] ?? 14)));

if ($userId <= 0 || $bookId <= 0) {
    setFlash('error', 'Укажите читателя и книгу для выдачи.');
    header('Location: /admin.php');
    exit;
}

$pdo = db();
try {
    $pdo->beginTransaction();

    $stBook = $pdo->prepare('SELECT id, title, status FROM books WHERE id = :id FOR UPDATE');
    $stBook->execute([':id' => $bookId]);
    $book = $stBook->fetch();

    if (!$book || $book['status'] !== 'available') {
        $pdo->rollBack();
        setFlash('error', 'Выбранная книга недоступна для выдачи.');
        header('Location: /admin.php');
        exit;
    }

    $stLoan = $pdo->prepare(
        "INSERT INTO loans (book_id, user_id, issued_by, issued_at, due_at, status)
         VALUES (:bid, :uid, :adm, CURDATE(), DATE_ADD(CURDATE(), INTERVAL :days DAY), 'active')"
    );
    $stLoan->execute([
        ':bid' => $bookId,
        ':uid' => $userId,
        ':adm' => (int)$admin['id'],
        ':days' => $days,
    ]);

    $stUpd = $pdo->prepare("UPDATE books SET status = 'issued' WHERE id = :id");
    $stUpd->execute([':id' => $bookId]);

    if ($requestId > 0) {
        $stReq = $pdo->prepare(
            "UPDATE loan_requests
             SET status = 'approved', processed_at = NOW(), processed_by = :adm
             WHERE id = :rid"
        );
        $stReq->execute([':adm' => (int)$admin['id'], ':rid' => $requestId]);
    } else {
        $stReq = $pdo->prepare(
            "UPDATE loan_requests
             SET status = 'approved', processed_at = NOW(), processed_by = :adm
             WHERE book_id = :bid AND user_id = :uid AND status = 'pending'"
        );
        $stReq->execute([':adm' => (int)$admin['id'], ':bid' => $bookId, ':uid' => $userId]);
    }

    $pdo->commit();
    setFlash('success', 'Книга «' . $book['title'] . '» успешно выдана читателю на ' . $days . ' дн.');
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    setFlash('error', 'Ошибка при оформлении выдачи книги.');
}

header('Location: /admin.php');
exit;
