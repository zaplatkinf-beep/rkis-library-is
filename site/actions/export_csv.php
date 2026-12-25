<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$type = $_GET['type'] ?? 'books';
$filename = $type === 'loans' ? 'library_loans_' . date('Ymd') . '.csv' : 'library_books_' . date('Ymd') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");

if ($type === 'loans') {
    fputcsv($out, ['ID выдачи', 'Книга', 'Автор', 'Читатель', 'Билет', 'Дата выдачи', 'Срок возврата', 'Статус'], ';');
    $rows = db()->query(
        'SELECT l.id, b.title, b.author, u.full_name, u.card_number, l.issued_at, l.due_at, l.status
         FROM loans l
         INNER JOIN books b ON b.id = l.book_id
         INNER JOIN users u ON u.id = l.user_id
         ORDER BY l.id ASC'
    )->fetchAll();
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'],
            $r['title'],
            $r['author'],
            $r['full_name'],
            $r['card_number'],
            formatDateRu($r['issued_at']),
            formatDateRu($r['due_at']),
            $r['status'] === 'active' ? 'На руках' : 'Возвращена',
        ], ';');
    }
} else {
    fputcsv($out, ['ID', 'Название', 'Автор', 'Жанр', 'ISBN', 'Статус'], ';');
    $rows = db()->query('SELECT id, title, author, genre, isbn, status FROM books ORDER BY id ASC')->fetchAll();
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'],
            $r['title'],
            $r['author'],
            $r['genre'],
            $r['isbn'],
            $r['status'] === 'available' ? 'Доступна' : 'Выдана',
        ], ';');
    }
}

fclose($out);
exit;
