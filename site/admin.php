<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/icons.php';

$admin = requireAdmin();

$totalBooks = (int)db()->query('SELECT COUNT(*) FROM books')->fetchColumn();
$issuedBooks = (int)db()->query("SELECT COUNT(*) FROM loans WHERE status = 'active'")->fetchColumn();
$overdueBooks = getTotalOverdueCount();

$readers = db()->query(
    "SELECT id, full_name, email, card_number FROM users WHERE role = 'reader' ORDER BY id ASC"
)->fetchAll();

$activeLoansRaw = db()->query(
    "SELECT l.id, l.user_id, l.book_id, l.issued_at, l.due_at, b.title, b.author, b.cover_key
     FROM loans l
     INNER JOIN books b ON b.id = l.book_id
     WHERE l.status = 'active'
     ORDER BY l.due_at ASC"
)->fetchAll();

$loansByUser = [];
foreach ($activeLoansRaw as $ln) {
    $loansByUser[(int)$ln['user_id']][] = $ln;
}

$availableBooks = db()->query(
    "SELECT id, title, author, genre, cover_key FROM books WHERE status = 'available' ORDER BY id ASC"
)->fetchAll();

$pendingRequests = db()->query(
    "SELECT r.id, r.book_id, r.user_id, r.created_at,
            u.full_name AS reader_name, u.card_number,
            b.title AS book_title, b.author AS book_author, b.cover_key, b.status AS book_status
     FROM loan_requests r
     INNER JOIN users u ON u.id = r.user_id
     INNER JOIN books b ON b.id = r.book_id
     WHERE r.status = 'pending'
     ORDER BY r.created_at ASC"
)->fetchAll();

$activePage = 'admin';
$pageTitle = 'Библиотека — Управление читателями';
require __DIR__ . '/includes/header.php';
?>

<section class="stats-grid">
  <div class="stat-card">
    <span class="stat-label">Всего книг</span>
    <strong class="stat-value stat-purple"><?= $totalBooks ?></strong>
  </div>
  <div class="stat-card">
    <span class="stat-label">Выдано</span>
    <strong class="stat-value stat-blue"><?= $issuedBooks ?></strong>
  </div>
  <div class="stat-card">
    <span class="stat-label">Просрочено</span>
    <strong class="stat-value stat-red"><?= $overdueBooks ?></strong>
  </div>
</section>

<?php if (!empty($pendingRequests)): ?>
  <section class="panel-card pending-card">
    <div class="panel-head-row">
      <div>
        <h2 class="panel-title-sm">Поступившие заявки на выдачу книг</h2>
        <p class="panel-subtitle">Одобрите заявку для оформления выдачи читателю на 14 дней</p>
      </div>
    </div>
    <div class="pending-list">
      <?php foreach ($pendingRequests as $req): ?>
        <div class="pending-item">
          <div class="pending-item-info">
            <span class="mini-cover"><?= renderBookCover($req['cover_key'], 30) ?></span>
            <div>
              <strong><?= e($req['book_title']) ?></strong>
              <span class="muted-inline">— <?= e($req['book_author']) ?></span>
              <div class="muted-small">
                Читатель: <?= e($req['reader_name']) ?> · Билет №<?= e($req['card_number']) ?> · <?= e(date('d.m.Y H:i', strtotime($req['created_at']))) ?>
              </div>
            </div>
          </div>
          <div class="pending-actions">
            <?php if ($req['book_status'] === 'available'): ?>
              <form method="post" action="/actions/loan_issue.php" class="inline-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="user_id" value="<?= (int)$req['user_id'] ?>">
                <input type="hidden" name="book_id" value="<?= (int)$req['book_id'] ?>">
                <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                <button type="submit" class="btn-green-sm">Выдать по заявке</button>
              </form>
            <?php endif; ?>
            <form method="post" action="/actions/request_reject.php" class="inline-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
              <button type="submit" class="btn-outline-sm">Отклонить</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

<section class="panel-card readers-panel">
  <div class="panel-head-row">
    <div>
      <h1 class="panel-title">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="#7C3AED" stroke-width="2" stroke-linecap="round"/>
          <circle cx="9" cy="7" r="4" stroke="#7C3AED" stroke-width="2"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke="#7C3AED" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <span>Управление читателями</span>
      </h1>
      <p class="panel-subtitle">Выдавайте, принимайте и продлевайте книги</p>
    </div>
    <div class="panel-tools">
      <a href="/actions/export_csv.php?type=books" class="btn-outline-sm">Выгрузка каталога CSV</a>
      <a href="/actions/export_csv.php?type=loans" class="btn-outline-sm">Выгрузка выдач CSV</a>
    </div>
  </div>

  <div class="readers-list">
    <?php foreach ($readers as $reader): ?>
      <?php $rLoans = $loansByUser[(int)$reader['id']] ?? []; ?>
      <article class="reader-card">
        <div class="reader-top">
          <div class="reader-info">
            <span class="reader-avatar"><?= e(getInitials($reader['full_name'])) ?></span>
            <div>
              <h2 class="reader-name"><?= e($reader['full_name']) ?></h2>
              <p class="reader-ticket">Билет №<?= e($reader['card_number']) ?></p>
            </div>
          </div>
          <button
            type="button"
            class="btn-issue"
            data-open-issue
            data-user-id="<?= (int)$reader['id'] ?>"
            data-user-name="<?= e($reader['full_name']) ?>"
          >
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="2"/>
              <path d="M12 8v8M8 12h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span>Выдать</span>
          </button>
        </div>

        <div class="reader-books">
          <?php if (empty($rLoans)): ?>
            <p class="no-books">Нет активных книг</p>
          <?php else: ?>
            <div class="active-books-label">АКТИВНЫЕ КНИГИ</div>
            <?php foreach ($rLoans as $ln): ?>
              <?php $ov = calcOverdueDays($ln['due_at']); ?>
              <div class="reader-book-row">
                <div class="reader-book-left">
                  <span class="mini-cover"><?= renderBookCover($ln['cover_key'], 28) ?></span>
                  <div>
                    <div class="reader-book-title"><?= e($ln['title']) ?></div>
                    <div class="reader-book-due <?= $ov > 0 ? 'due-overdue' : '' ?>">
                      До <?= e(formatDateRu($ln['due_at'])) ?>
                      <?php if ($ov > 0): ?>
                        • Просрочено <?= $ov ?> дн.
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
                <div class="reader-book-actions">
                  <button
                    type="button"
                    class="icon-btn icon-btn-extend"
                    title="Продлить срок чтения книги"
                    data-open-extend
                    data-loan-id="<?= (int)$ln['id'] ?>"
                    data-reader-name="<?= e($reader['full_name']) ?>"
                    data-book-title="<?= e($ln['title']) ?>"
                    data-book-author="<?= e($ln['author']) ?>"
                    data-book-cover="<?= e($ln['cover_key']) ?>"
                  >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                      <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                  </button>
                  <button
                    type="button"
                    class="icon-btn icon-btn-return"
                    title="Принять книгу у читателя"
                    data-open-return
                    data-loan-id="<?= (int)$ln['id'] ?>"
                    data-reader-name="<?= e($reader['full_name']) ?>"
                    data-book-title="<?= e($ln['title']) ?>"
                    data-book-author="<?= e($ln['author']) ?>"
                    data-book-cover="<?= e($ln['cover_key']) ?>"
                  >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="m5 13 4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </button>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- Модальное окно «Выдать книгу» -->
<div class="modal-backdrop" id="issueModal" role="dialog" aria-modal="true" aria-labelledby="issueModalTitle">
  <div class="modal-card modal-lg">
    <button type="button" class="modal-close" data-close-modal aria-label="Закрыть">&times;</button>
    <h2 class="modal-title" id="issueModalTitle">Выдать книгу</h2>
    <p class="modal-subtitle">Выберите книгу из доступных для выдачи</p>

    <?php if (empty($availableBooks)): ?>
      <p class="no-books">Сейчас нет свободных книг для выдачи.</p>
    <?php else: ?>
      <div class="issue-books-grid">
        <?php foreach ($availableBooks as $ab): ?>
          <form method="post" action="/actions/loan_issue.php" class="issue-book-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="user_id" class="issue-user-id" value="">
            <input type="hidden" name="book_id" value="<?= (int)$ab['id'] ?>">
            <button type="submit" class="issue-book-tile">
              <span class="tile-cover"><?= renderBookCover($ab['cover_key'], 36) ?></span>
              <span class="tile-info">
                <span class="tile-title"><?= e($ab['title']) ?></span>
                <span class="tile-author"><?= e($ab['author']) ?></span>
                <span class="genre-pill"><?= e($ab['genre']) ?></span>
              </span>
            </button>
          </form>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Модальное окно «Продлить срок» -->
<div class="modal-backdrop" id="extendModal" role="dialog" aria-modal="true" aria-labelledby="extendModalTitle">
  <div class="modal-card modal-sm">
    <button type="button" class="modal-close" data-close-modal aria-label="Закрыть">&times;</button>
    <h2 class="modal-title modal-title-icon" id="extendModalTitle">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="12" cy="12" r="9" stroke="#7C3AED" stroke-width="2"/>
        <path d="M12 7v5l3 2" stroke="#7C3AED" stroke-width="2" stroke-linecap="round"/>
      </svg>
      <span>Продлить срок</span>
    </h2>
    <p class="modal-subtitle" id="extendSubtitle"></p>

    <div class="modal-book-preview">
      <span class="mini-cover" id="extendCover"></span>
      <div>
        <strong id="extendBookTitle"></strong>
        <div class="muted-small" id="extendBookAuthor"></div>
      </div>
    </div>

    <form method="post" action="/actions/loan_extend.php" class="stack-form">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="loan_id" id="extendLoanId" value="">
      <div class="form-group">
        <label for="extendDays">Продлить на дней</label>
        <input id="extendDays" type="number" name="days" value="14" min="1" max="90" required>
      </div>
      <div class="modal-footer-btns">
        <button type="button" class="btn-outline" data-close-modal>Отмена</button>
        <button type="submit" class="btn-primary">Продлить</button>
      </div>
    </form>
  </div>
</div>

<!-- Модальное окно «Принять книгу» -->
<div class="modal-backdrop" id="returnModal" role="dialog" aria-modal="true" aria-labelledby="returnModalTitle">
  <div class="modal-card modal-sm">
    <button type="button" class="modal-close" data-close-modal aria-label="Закрыть">&times;</button>
    <h2 class="modal-title modal-title-icon" id="returnModalTitle">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="12" cy="12" r="9" stroke="#16A34A" stroke-width="2"/>
        <path d="m9 12 2 2 4-4" stroke="#16A34A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>Принять книгу</span>
    </h2>
    <p class="modal-subtitle" id="returnSubtitle"></p>

    <div class="modal-book-preview">
      <span class="mini-cover" id="returnCover"></span>
      <div>
        <strong id="returnBookTitle"></strong>
        <div class="muted-small" id="returnBookAuthor"></div>
      </div>
    </div>

    <form method="post" action="/actions/loan_return.php">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="loan_id" id="returnLoanId" value="">
      <div class="modal-footer-btns">
        <button type="button" class="btn-outline" data-close-modal>Отмена</button>
        <button type="submit" class="btn-green">Принять</button>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
