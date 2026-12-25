</main>

<!-- Модальное окно авторизации -->
<div class="modal-backdrop <?= $authModalDefault === 'login' ? 'open' : '' ?>" id="loginModal" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle">
  <div class="modal-card modal-sm">
    <button type="button" class="modal-close" data-close-modal aria-label="Закрыть">&times;</button>
    <h2 class="modal-title" id="loginModalTitle">Вход в систему</h2>
    <p class="modal-subtitle">Введите email и пароль для входа в личный кабинет</p>
    <form method="post" action="/actions/login.php" class="stack-form">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <div class="form-group">
        <label for="loginEmail">Email</label>
        <input id="loginEmail" type="email" name="email" required placeholder="petrov@library.ru" autocomplete="email">
      </div>
      <div class="form-group">
        <label for="loginPassword">Пароль</label>
        <input id="loginPassword" type="password" name="password" required placeholder="Введите пароль" autocomplete="current-password">
      </div>
      <button type="submit" class="btn-primary-full">Войти</button>
    </form>
    <p class="modal-switch">Нет аккаунта? <button type="button" class="link-btn" data-switch-modal="registerModal">Зарегистрироваться</button></p>
  </div>
</div>

<!-- Модальное окно регистрации читателя -->
<div class="modal-backdrop <?= $authModalDefault === 'register' ? 'open' : '' ?>" id="registerModal" role="dialog" aria-modal="true" aria-labelledby="registerModalTitle">
  <div class="modal-card modal-sm">
    <button type="button" class="modal-close" data-close-modal aria-label="Закрыть">&times;</button>
    <h2 class="modal-title" id="registerModalTitle">Регистрация читателя</h2>
    <p class="modal-subtitle">Создайте учётную запись для подачи заявок на выдачу книг</p>
    <form method="post" action="/actions/register.php" class="stack-form">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <div class="form-group">
        <label for="regName">Фамилия и имя</label>
        <input id="regName" type="text" name="full_name" required minlength="3" maxlength="150" placeholder="Иванов Сергей">
      </div>
      <div class="form-group">
        <label for="regEmail">Email</label>
        <input id="regEmail" type="email" name="email" required placeholder="ivanov@example.ru" autocomplete="email">
      </div>
      <div class="form-group">
        <label for="regPassword">Пароль</label>
        <input id="regPassword" type="password" name="password" required minlength="6" placeholder="Минимум 6 символов" autocomplete="new-password">
      </div>
      <div class="form-group">
        <label for="regPassword2">Повтор пароля</label>
        <input id="regPassword2" type="password" name="password_confirm" required minlength="6" placeholder="Повторите пароль" autocomplete="new-password">
      </div>
      <button type="submit" class="btn-primary-full">Зарегистрироваться</button>
    </form>
    <p class="modal-switch">Уже есть аккаунт? <button type="button" class="link-btn" data-switch-modal="loginModal">Войти</button></p>
  </div>
</div>

<!-- Модальное окно просмотра книги и подачи заявки -->
<div class="modal-backdrop" id="bookModal" role="dialog" aria-modal="true" aria-labelledby="bookModalTitle">
  <div class="modal-card modal-book">
    <button type="button" class="modal-close" data-close-modal aria-label="Закрыть">&times;</button>
    <div class="book-modal-head">
      <div class="book-modal-icon" id="bmIcon"></div>
      <div>
        <h2 class="modal-title" id="bookModalTitle"></h2>
        <p class="book-modal-author" id="bmAuthor"></p>
      </div>
    </div>
    <div class="book-modal-badges">
      <span class="badge badge-available" id="bmStatus">Доступна</span>
      <span class="genre-pill" id="bmGenre"></span>
    </div>
    <p class="book-modal-isbn">ISBN: <span id="bmIsbn"></span></p>
    <p class="book-modal-desc" id="bmDesc"></p>

    <div id="bmActionAvailable">
      <?php if ($user !== null): ?>
        <form method="post" action="/actions/request_book.php">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="book_id" id="bmBookId" value="">
          <button type="submit" class="btn-primary-full">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16.5H6.5A2.5 2.5 0 0 0 4 22V5.5Z" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span>Взять книгу</span>
          </button>
        </form>
      <?php else: ?>
        <div class="guest-notice">
          <p>Для подачи заявки на выдачу книги необходимо авторизоваться в системе.</p>
          <button type="button" class="btn-primary-full" data-switch-modal="loginModal">Войти и взять книгу</button>
        </div>
      <?php endif; ?>
    </div>
    <div id="bmActionIssued" class="issued-notice" hidden>
      Книга сейчас находится на руках у другого читателя.
    </div>

    <?php if ($isAdmin): ?>
      <div class="admin-book-actions">
        <button type="button" class="btn-outline-sm" id="bmEditBtn">Редактировать</button>
        <form method="post" action="/actions/book_delete.php" onsubmit="return confirm('Удалить книгу из каталога?');">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="book_id" id="bmDeleteId" value="">
          <button type="submit" class="btn-danger-sm">Удалить</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php if ($isAdmin): ?>
<!-- Модальное окно добавления/редактирования книги -->
<div class="modal-backdrop" id="bookFormModal" role="dialog" aria-modal="true" aria-labelledby="bookFormTitle">
  <div class="modal-card modal-sm">
    <button type="button" class="modal-close" data-close-modal aria-label="Закрыть">&times;</button>
    <h2 class="modal-title" id="bookFormTitle">Добавить книгу</h2>
    <p class="modal-subtitle">Заполните карточку издания для каталога библиотеки</p>
    <form method="post" action="/actions/book_save.php" class="stack-form">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="id" id="bfId" value="">
      <div class="form-group">
        <label for="bfTitle">Название книги</label>
        <input id="bfTitle" type="text" name="title" required maxlength="200" placeholder="Например: Преступление и наказание">
      </div>
      <div class="form-group">
        <label for="bfAuthor">Автор</label>
        <input id="bfAuthor" type="text" name="author" required maxlength="150" placeholder="Например: Фёдор Достоевский">
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label for="bfGenre">Жанр</label>
          <input id="bfGenre" type="text" name="genre" required maxlength="100" placeholder="Классика">
        </div>
        <div class="form-group">
          <label for="bfIsbn">ISBN</label>
          <input id="bfIsbn" type="text" name="isbn" required maxlength="32" placeholder="978-5-17-000000-0">
        </div>
      </div>
      <div class="form-group">
        <label for="bfCover">Иконка обложки</label>
        <select id="bfCover" name="cover_key">
          <option value="open_book">Открытая книга</option>
          <option value="book_stack">Стопка книг</option>
          <option value="red_book">Красная книга</option>
          <option value="green_book">Зелёная книга</option>
          <option value="magic_book">Книга фэнтези</option>
          <option value="alchemist">Звёздная книга</option>
          <option value="bird_book">Классическая иллюстрация</option>
          <option value="dune_cactus">Фантастика</option>
          <option value="book_blue">Фиолетовая книга</option>
        </select>
      </div>
      <div class="form-group">
        <label for="bfDesc">Краткое описание</label>
        <textarea id="bfDesc" name="description" rows="2" placeholder="Аннотация книги"></textarea>
      </div>
      <div class="modal-footer-btns">
        <button type="button" class="btn-outline" data-close-modal>Отмена</button>
        <button type="submit" class="btn-primary">Сохранить</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<script src="/assets/js/app.js"></script>
</body>
</html>
