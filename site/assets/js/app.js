(function () {
  function openModal(id) {
    const el = document.getElementById(id);
    if (el) {
      el.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeAllModals() {
    document.querySelectorAll('.modal-backdrop.open').forEach(function (m) {
      m.classList.remove('open');
    });
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-open-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openModal(btn.getAttribute('data-open-modal'));
    });
  });

  document.querySelectorAll('[data-switch-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      closeAllModals();
      openModal(btn.getAttribute('data-switch-modal'));
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
    btn.addEventListener('click', closeAllModals);
  });

  document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
    backdrop.addEventListener('click', function (e) {
      if (e.target === backdrop) {
        closeAllModals();
      }
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeAllModals();
    }
  });

  // Live filtering on catalog quick search
  const quickInput = document.getElementById('quickSearchInput');
  if (quickInput) {
    quickInput.addEventListener('input', function () {
      const term = quickInput.value.trim().toLowerCase();
      document.querySelectorAll('#booksGrid [data-book-card]').forEach(function (card) {
        const hay = card.getAttribute('data-search') || '';
        card.style.display = term === '' || hay.indexOf(term) !== -1 ? '' : 'none';
      });
    });
  }

  // Book detail modal
  let currentBookData = null;
  document.querySelectorAll('[data-book-card]').forEach(function (card) {
    card.addEventListener('click', function () {
      const iconEl = card.querySelector('.book-cover-icon');
      currentBookData = {
        id: card.getAttribute('data-id'),
        title: card.getAttribute('data-title'),
        author: card.getAttribute('data-author'),
        genre: card.getAttribute('data-genre'),
        isbn: card.getAttribute('data-isbn'),
        cover: card.getAttribute('data-cover'),
        desc: card.getAttribute('data-desc'),
        status: card.getAttribute('data-status'),
        svg: iconEl ? iconEl.innerHTML : ''
      };

      document.getElementById('bmIcon').innerHTML = currentBookData.svg;
      document.getElementById('bookModalTitle').textContent = currentBookData.title;
      document.getElementById('bmAuthor').textContent = currentBookData.author;
      document.getElementById('bmGenre').textContent = currentBookData.genre;
      document.getElementById('bmIsbn').textContent = currentBookData.isbn;
      document.getElementById('bmDesc').textContent = currentBookData.desc;

      const statusBadge = document.getElementById('bmStatus');
      const availBlock = document.getElementById('bmActionAvailable');
      const issuedBlock = document.getElementById('bmActionIssued');

      if (currentBookData.status === 'available') {
        statusBadge.textContent = 'Доступна';
        statusBadge.className = 'badge badge-available';
        availBlock.hidden = false;
        issuedBlock.hidden = true;
      } else {
        statusBadge.textContent = 'Выдана';
        statusBadge.className = 'badge badge-issued';
        availBlock.hidden = true;
        issuedBlock.hidden = false;
      }

      const bookIdInput = document.getElementById('bmBookId');
      if (bookIdInput) bookIdInput.value = currentBookData.id;

      const delIdInput = document.getElementById('bmDeleteId');
      if (delIdInput) delIdInput.value = currentBookData.id;

      openModal('bookModal');
    });
  });

  // Admin: add / edit book modal
  const openAddBtn = document.getElementById('openAddBookBtn');
  if (openAddBtn) {
    openAddBtn.addEventListener('click', function () {
      document.getElementById('bookFormTitle').textContent = 'Добавить книгу';
      document.getElementById('bfId').value = '';
      document.getElementById('bfTitle').value = '';
      document.getElementById('bfAuthor').value = '';
      document.getElementById('bfGenre').value = '';
      document.getElementById('bfIsbn').value = '';
      document.getElementById('bfCover').value = 'open_book';
      document.getElementById('bfDesc').value = '';
      openModal('bookFormModal');
    });
  }

  const editBtn = document.getElementById('bmEditBtn');
  if (editBtn) {
    editBtn.addEventListener('click', function () {
      if (!currentBookData) return;
      closeAllModals();
      document.getElementById('bookFormTitle').textContent = 'Редактировать книгу';
      document.getElementById('bfId').value = currentBookData.id;
      document.getElementById('bfTitle').value = currentBookData.title;
      document.getElementById('bfAuthor').value = currentBookData.author;
      document.getElementById('bfGenre').value = currentBookData.genre;
      document.getElementById('bfIsbn').value = currentBookData.isbn;
      document.getElementById('bfCover').value = currentBookData.cover;
      document.getElementById('bfDesc').value = currentBookData.desc;
      openModal('bookFormModal');
    });
  }

  // Admin: issue book modal
  document.querySelectorAll('[data-open-issue]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const uid = btn.getAttribute('data-user-id');
      const uname = btn.getAttribute('data-user-name');
      document.getElementById('issueModalTitle').textContent = 'Выдать книгу: ' + uname;
      document.querySelectorAll('#issueModal .issue-user-id').forEach(function (inp) {
        inp.value = uid;
      });
      openModal('issueModal');
    });
  });

  // Admin: extend loan modal
  document.querySelectorAll('[data-open-extend]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const row = btn.closest('.reader-book-row');
      const coverEl = row ? row.querySelector('.mini-cover') : null;
      document.getElementById('extendLoanId').value = btn.getAttribute('data-loan-id');
      document.getElementById('extendSubtitle').textContent = 'Продление срока возврата для ' + btn.getAttribute('data-reader-name');
      document.getElementById('extendBookTitle').textContent = btn.getAttribute('data-book-title');
      document.getElementById('extendBookAuthor').textContent = btn.getAttribute('data-book-author');
      document.getElementById('extendCover').innerHTML = coverEl ? coverEl.innerHTML : '';
      document.getElementById('extendDays').value = '14';
      openModal('extendModal');
    });
  });

  // Admin: return loan modal
  document.querySelectorAll('[data-open-return]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const row = btn.closest('.reader-book-row');
      const coverEl = row ? row.querySelector('.mini-cover') : null;
      document.getElementById('returnLoanId').value = btn.getAttribute('data-loan-id');
      document.getElementById('returnSubtitle').textContent = 'Подтвердите возврат книги от ' + btn.getAttribute('data-reader-name');
      document.getElementById('returnBookTitle').textContent = btn.getAttribute('data-book-title');
      document.getElementById('returnBookAuthor').textContent = btn.getAttribute('data-book-author');
      document.getElementById('returnCover').innerHTML = coverEl ? coverEl.innerHTML : '';
      openModal('returnModal');
    });
  });
})();
