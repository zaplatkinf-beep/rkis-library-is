<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/icons.php';

$user = currentUser();
$loans = [];
$requests = [];

if ($user !== null) {
    $stmt = db()->prepare(
        "SELECT l.id, l.issued_at, l.due_at, b.title, b.author, b.cover_key, b.genre
         FROM loans l
         INNER JOIN books b ON b.id = l.book_id
         WHERE l.user_id = :uid AND l.status = 'active'
         ORDER BY l.due_at ASC"
    );
    $stmt->execute([':uid' => (int)$user['id']]);
    $loans = $stmt->fetchAll();

    $stReq = db()->prepare(
        "SELECT r.id, r.status, r.created_at, b.title, b.author, b.cover_key
         FROM loan_requests r
         INNER JOIN books b ON b.id = r.book_id
         WHERE r.user_id = :uid
         ORDER BY r.created_at DESC
         LIMIT 10"
    );
    $stReq->execute([':uid' => (int)$user['id']]);
    $requests = $stReq->fetchAll();
}

$activePage = 'my_books';
$pageTitle = 'Библиотека — Мои книги';
require __DIR__ . '/includes/header.php';
?>

<?php if ($user === null): ?>
  <section class="panel-card empty-auth-card">
    <h1 class="panel-title">Личный кабинет читателя</h1>
    <p class="panel-subtitle">Войдите в систему или зарегистрируйтесь, чтобы просматривать взятые книги, сроки возврата и статус заявок.</p>
    <div class="auth-cta-row">
      <button type="button" class="btn-primary" data-open-modal="loginModal">Войти</button>
      <button type="button" class="btn-outline" data-open-modal="registerModal">Регистрация</button>
    </div>
  </section>
<?php else: ?>
  <section class="my-books-list">
    <?php if (empty($loans)): ?>
      <div class="panel-card empty-state">
        <p>У вас сейчас нет выданных книг. Выберите издание в каталоге и отправьте заявку на выдачу.</p>
        <a href="/index.php" class="btn-primary">Перейти в каталог</a>
      </div>
    <?php else: ?>
      <?php foreach ($loans as $loan): ?>
        <?php $overdueDays = calcOverdueDays($loan['due_at']); ?>
        <article class="loan-card <?= $overdueDays > 0 ? 'loan-card-overdue' : '' ?>">
          <div class="loan-card-left">
            <div class="loan-cover-icon"><?= renderBookCover($loan['cover_key'], 42) ?></div>
            <div class="loan-meta">
              <h2 class="loan-title"><?= e($loan['title']) ?></h2>
              <p class="loan-author"><?= e($loan['author']) ?></p>
              <div class="loan-dates">
                <span>
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-width="2"/>
                  </svg>
                  Взята: <?= e(formatDateRu($loan['issued_at'])) ?>
                </span>
                <span>
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-width="2"/>
                  </svg>
                  Вернуть до: <?= e(formatDateRu($loan['due_at'])) ?>
                </span>
              </div>
            </div>
          </div>

          <div class="loan-card-right">
            <?php if ($overdueDays > 0): ?>
              <span class="status-pill status-overdue">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                  <path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Просрочено <?= $overdueDays ?> дн.
              </span>
            <?php else: ?>
              <span class="status-pill status-ontime">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                  <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                В срок
              </span>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <?php if (!empty($requests)): ?>
    <section class="panel-card requests-section">
      <h2 class="section-subheading">Мои заявки на выдачу книг</h2>
      <div class="requests-list">
        <?php foreach ($requests as $req): ?>
          <?php
          $statusMap = [
              'pending' => ['Ожидает выдачи', 'req-pending'],
              'approved' => ['Выдана', 'req-approved'],
              'rejected' => ['Отклонена', 'req-rejected'],
          ];
          [$stLabel, $stClass] = $statusMap[$req['status']] ?? ['Обработана', 'req-pending'];
          ?>
          <div class="request-row">
            <div class="request-row-left">
              <span class="mini-cover"><?= renderBookCover($req['cover_key'], 28) ?></span>
              <div>
                <strong><?= e($req['title']) ?></strong>
                <span class="muted-inline">— <?= e($req['author']) ?></span>
                <div class="muted-small">Отправлена: <?= e(date('d.m.Y H:i', strtotime($req['created_at']))) ?></div>
              </div>
            </div>
            <span class="req-badge <?= $stClass ?>"><?= $stLabel ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
