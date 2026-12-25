<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? null)) {
    header('Location: /index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$title = trim((string)($_POST['title'] ?? ''));
$author = trim((string)($_POST['author'] ?? ''));
$genre = trim((string)($_POST['genre'] ?? ''));
$isbn = trim((string)($_POST['isbn'] ?? ''));
$coverKey = trim((string)($_POST['cover_key'] ?? 'open_book'));
$description = trim((string)($_POST['description'] ?? ''));

$allowedCovers = [
    'open_book', 'book_stack', 'magic_book', 'red_book',
    'green_book', 'alchemist', 'bird_book', 'dune_cactus', 'book_blue'
];
if (!in_array($coverKey, $allowedCovers, true)) {
    $coverKey = 'open_book';
}

if ($title === '' || $author === '' || $genre === '' || $isbn === '') {
    setFlash('error', 'Заполните обязательные поля карточки книги.');
    header('Location: /index.php');
    exit;
}

try {
    if ($id > 0) {
        $stmt = db()->prepare(
            'UPDATE books
             SET title = :title, author = :author, genre = :genre, isbn = :isbn, cover_key = :cover, description = :desc
             WHERE id = :id'
        );
        $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':genre' => $genre,
            ':isbn' => $isbn,
            ':cover' => $coverKey,
            ':desc' => $description,
            ':id' => $id,
        ]);
        setFlash('success', 'Данные книги «' . $title . '» обновлены.');
    } else {
        $stmt = db()->prepare(
            'INSERT INTO books (title, author, genre, isbn, cover_key, description, status)
             VALUES (:title, :author, :genre, :isbn, :cover, :desc, :st)'
        );
        $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':genre' => $genre,
            ':isbn' => $isbn,
            ':cover' => $coverKey,
            ':desc' => $description,
            ':st' => 'available',
        ]);
        setFlash('success', 'Книга «' . $title . '» добавлена в каталог.');
    }
} catch (PDOException $ex) {
    setFlash('error', 'Не удалось сохранить книгу. Проверьте уникальность ISBN.');
}

header('Location: /index.php');
exit;
