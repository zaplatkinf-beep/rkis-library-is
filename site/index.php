<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/icons.php';

$q = trim((string)($_GET['q'] ?? ''));
if ($q !== '') {
    $stmt = db()->prepare(
        'SELECT * FROM books
         WHERE title LIKE :q1 OR author LIKE :q2 OR genre LIKE :q3 OR isbn LIKE :q4
         ORDER BY id ASC'
    );
    $like = '%' . $q . '%';
    $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);
    $books = $stmt->fetchAll();
} else {
    $books = db()->query('SELECT * FROM books ORDER BY id ASC')->fetchAll();
}

$pendingBookIds = [];
$user = currentUser();
if ($user !== null) {
    $stReq = db()->prepare("SELECT book_id FROM loan_requests WHERE user_id = :uid AND status = 'pending'");
    $stReq->execute([':uid' => (int)$user['id']]);
    $pendingBookIds = array_map('intval', $stReq->fetchAll(PDO::FETCH_COLUMN));
}

$activePage = 'catalog';
$pageTitle = 'Библиотека — Каталог книг';
require __DIR__ . '/includes/header.php';
?>

<section class="catalog-toolbar">
  <form method="get" action="/index.php" class="quick-search-form">
    <div class="search-input-wrap">
      <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
        <path d="m20 20-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>
      <input
        type="search"
        name="q"
        id="quickSearchInput"
        value="<?= e($q) ?>"
        placeholder="Найти книгу, автора или жанр..."
        aria-label="Быстрый поиск книг"
      >
    </div>
  </form>

  <?php if ($isAdmin): ?>
    <button type="button" class="btn-add-book" id="openAddBookBtn">
      <span>+ Добавить книгу</span>
    </button>
  <?php endif; ?>
</section>

<section class="books-grid" id="booksGrid">
  <?php if (empty($books)): ?>
    <div class="empty-state">
      <p>По вашему запросу книги не найдены.</p>
      <a href="/index.php" class="btn-outline-sm">Показать весь каталог</a>
    </div>
  <?php else: ?>
    <?php foreach ($books as $book): ?>
      <?php
      $isAvailable = $book['status'] === 'available';
      $hasPending = in_array((int)$book['id'], $pendingBookIds, true);
      $coverSvg = renderBookCover($book['cover_key'], 42);
      ?>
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
        data-search="<?= e(mb_strtolower($book['title'] . ' ' . $book['author'] . ' ' . $book['genre'] . ' ' . $book['isbn'])) ?>"
      >
        <div class="book-card-top">
          <div class="book-cover-icon"><?= $coverSvg ?></div>
          <?php if ($hasPending && $isAvailable): ?>
            <span class="badge badge-pending">Заявка</span>
          <?php elseif ($isAvailable): ?>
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
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
