<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$user = requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    header('Location: /index.php');
    exit;
}

$bookId = (int)($_POST['book_id'] ?? 0);
if ($bookId <= 0) {
    setFlash('error', 'Не выбрана книга для заявки.');
    header('Location: /index.php');
    exit;
}

$stmt = db()->prepare('SELECT id, title, status FROM books WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $bookId]);
$book = $stmt->fetch();

if (!$book) {
    setFlash('error', 'Книга не найдена в каталоге.');
    header('Location: /index.php');
    exit;
}

if ($book['status'] !== 'available') {
    setFlash('error', 'Книга уже выдана другому читателю.');
    header('Location: /index.php');
    exit;
}

$dup = db()->prepare(
    "SELECT id FROM loan_requests WHERE book_id = :bid AND user_id = :uid AND status = 'pending' LIMIT 1"
);
$dup->execute([':bid' => $bookId, ':uid' => (int)$user['id']]);
if ($dup->fetch()) {
    setFlash('error', 'Вы уже подали заявку на книгу «' . $book['title'] . '».');
    header('Location: /my_books.php');
    exit;
}

$ins = db()->prepare('INSERT INTO loan_requests (book_id, user_id, status) VALUES (:bid, :uid, :st)');
$ins->execute([
    ':bid' => $bookId,
    ':uid' => (int)$user['id'],
    ':st' => 'pending',
]);

setFlash('success', 'Заявка на выдачу книги «' . $book['title'] . '» отправлена администратору.');
header('Location: /my_books.php');
exit;
