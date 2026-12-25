<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/icons.php';

$user = currentUser();
$isAdmin = $user !== null && $user['role'] === 'admin';
$activePage = $activePage ?? 'catalog';
$pageTitle = $pageTitle ?? 'Библиотека — Система управления';
$flash = pullFlash();

$overdueCount = 0;
if ($user !== null) {
    $overdueCount = $isAdmin ? getTotalOverdueCount() : getUserOverdueCount((int)$user['id']);
}
$authModalDefault = $_GET['auth'] ?? '';
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a href="/index.php" class="brand">
      <span class="brand-logo" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
          <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16.5H6.5A2.5 2.5 0 0 0 4 22V5.5Z" stroke="#fff" stroke-width="2" stroke-linejoin="round"/>
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" stroke="#fff" stroke-width="2"/>
        </svg>
      </span>
      <span class="brand-text">
        <span class="brand-title">Библиотека</span>
        <span class="brand-sub">Система управления</span>
      </span>
    </a>

    <div class="topbar-actions">
      <?php if ($user !== null): ?>
        <?php if ($overdueCount > 0): ?>
          <a href="<?= $isAdmin ? '/admin.php' : '/my_books.php' ?>" class="overdue-pill" title="Просроченные книги">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span><?= $overdueCount ?> просрочено</span>
          </a>
        <?php endif; ?>

        <div class="user-badge">
          <span class="user-avatar"><?= e(getInitials($user['full_name'], $user['role'])) ?></span>
          <span class="user-label"><?= $isAdmin ? 'Администратор' : e($user['full_name']) ?></span>
        </div>

        <form method="post" action="/actions/logout.php" class="inline-form">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
          <button type="submit" class="btn-outline-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Выход</span>
          </button>
        </form>
      <?php else: ?>
        <button type="button" class="btn-outline-sm" data-open-modal="loginModal">Вход</button>
        <button type="button" class="btn-primary-sm" data-open-modal="registerModal">Регистрация</button>
      <?php endif; ?>
    </div>
  </div>
</header>

<div class="container">
  <nav class="main-nav" aria-label="Основная навигация">
    <a href="/index.php" class="nav-tab <?= $activePage === 'catalog' ? 'active' : '' ?>">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M4 19.5V5.5M9 19.5V5.5M14 19.5V7.5M19 19.5l-2-12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>
      <span>Каталог</span>
    </a>
    <a href="/search.php" class="nav-tab <?= $activePage === 'search' ? 'active' : '' ?>">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
        <path d="m20 20-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>
      <span>Поиск</span>
    </a>
    <a href="/my_books.php" class="nav-tab <?= $activePage === 'my_books' ? 'active' : '' ?>">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="2"/>
        <path d="M8 9h8M8 13h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>
      <span>Мои книги</span>
    </a>
    <?php if ($isAdmin): ?>
      <a href="/admin.php" class="nav-tab <?= $activePage === 'admin' ? 'active' : '' ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
          <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.01a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.01a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" stroke="currentColor" stroke-width="1.6"/>
        </svg>
        <span>Управление</span>
      </a>
    <?php endif; ?>
  </nav>

  <?php if ($flash !== null): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
      <?= e($flash['message']) ?>
    </div>
  <?php endif; ?>
</div>

<main class="container main-content">
