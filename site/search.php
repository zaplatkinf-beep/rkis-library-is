<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/icons.php';

$title = trim((string)($_GET['title'] ?? ''));
$author = trim((string)($_GET['author'] ?? ''));
$isbn = trim((string)($_GET['isbn'] ?? ''));
$genre = trim((string)($_GET['genre'] ?? ''));
$searched = isset($_GET['submitted']) || $title !== '' || $author !== '' || $isbn !== '' || $genre !== '';

$results = [];
if ($searched) {
    $where = [];
    $params = [];
    if ($title !== '') {
        $where[] = 'title LIKE :title';
        $params[':title'] = '%' . $title . '%';
    }
    if ($author !== '') {
        $where[] = 'author LIKE :author';
        $params[':author'] = '%' . $author . '%';
    }
    if ($isbn !== '') {
        $where[] = 'isbn LIKE :isbn';
        $params[':isbn'] = '%' . $isbn . '%';
    }
    if ($genre !== '') {
        $where[] = 'genre LIKE :genre';
        $params[':genre'] = '%' . $genre . '%';
    }
    $sql = 'SELECT * FROM books' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id ASC';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
}

$activePage = 'search';
$pageTitle = 'Библиотека — Расширенный поиск';
require __DIR__ . '/includes/header.php';
?>

<section class="panel-card">
  <div class="panel-header">
    <h1 class="panel-title">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="11" cy="11" r="7" stroke="#7C3AED" stroke-width="2.2"/>
        <path d="m20 20-3.5-3.5" stroke="#7C3AED" stroke-width="2.2" stroke-linecap="round"/>
      </svg>
      <span>Расширенный поиск</span>
    </h1>
    <p class="panel-subtitle">Найдите нужную книгу по различным критериям</p>
  </div>

  <form method="get" action="/search.php" class="adv-search-form">
    <input type="hidden" name="submitted" value="1">
    <div class="adv-grid">
      <div class="form-group">
        <label for="sTitle">Название книги</label>
        <input id="sTitle" type="text" name="title" value="<?= e($title) ?>" placeholder="Например: 1984">
      </div>
      <div class="form-group">
        <label for="sAuthor">Автор</label>
        <input id="sAuthor" type="text" name="author" value="<?= e($author) ?>" placeholder="Например: Оруэлл">
      </div>
      <div class="form-group">
        <label for="sIsbn">ISBN</label>
        <input id="sIsbn" type="text" name="isbn" value="<?= e($isbn) ?>" placeholder="978-5-17-098825-6">
      </div>
      <div class="form-group">
        <label for="sGenre">Жанр</label>
        <input id="sGenre" type="text" name="genre" value="<?= e($genre) ?>" placeholder="Например: Фэнтези">
      </div>
    </div>

    <button type="submit" class="btn-primary-full btn-search-submit">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.2"/>
        <path d="m20 20-3.5-3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
      </svg>
      <span>Найти книги</span>
    </button>
  </form>
</section>

<?php if ($searched): ?>
  <section class="search-results-block">
    <h2 class="section-heading">Результаты поиска: <?= count($results) ?></h2>
    <?php if (empty($results)): ?>
      <div class="empty-state">
        <p>По заданным критериям книги не найдены. Попробуйте изменить параметры поиска.</p>
      </div>
    <?php else: ?>
      <div class="books-grid">
        <?php foreach ($results as $book): ?>
          <?php $isAvailable = $book['status'] === 'available'; ?>
          <article
            class="book-card <?= $isAvailable ? 'book-card-clickable' : '' ?>"
            data-book-card
            data-id="<?= (int)$book['id'] ?>"
            data-title="<?= e($book['title']) ?>"
            data-author="<?= e($book['author']) ?>"
            data-genre="<?= e($book['genre']) ?>"
            data-isbn="<?= e($book['isbn']) ?>"
            data-cover="<?= e($book['cover_key']) ?>"
            data-desc="<?= e($book['description'] ?? '') ?>"
            data-status="<?= e($book['status']) ?>"
          >
            <div class="book-card-top">
              <div class="book-cover-icon"><?= renderBookCover($book['cover_key'], 42) ?></div>
              <?php if ($isAvailable): ?>
                <span class="badge badge-available">Доступна</span>
              <?php else: ?>
                <span class="badge badge-issued">Выдана</span>
              <?php endif; ?>
            </div>
            <h3 class="book-title"><?= e($book['title']) ?></h3>
            <p class="book-author"><?= e($book['author']) ?></p>
            <div class="book-card-bottom">
              <span class="genre-pill"><?= e($book['genre']) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
