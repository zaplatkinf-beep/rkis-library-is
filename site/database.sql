-- База данных библиотечной информационной системы (РКИС)
-- Кодировка UTF-8 (utf8mb4)

CREATE DATABASE IF NOT EXISTS `library_is`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `library_is`;

DROP TABLE IF EXISTS `loan_requests`;
DROP TABLE IF EXISTS `loans`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('reader', 'admin') NOT NULL DEFAULT 'reader',
  `card_number` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_card` (`card_number`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `books` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `genre` VARCHAR(100) NOT NULL,
  `isbn` VARCHAR(32) NOT NULL,
  `cover_key` VARCHAR(40) NOT NULL DEFAULT 'book_blue',
  `description` TEXT NULL,
  `status` ENUM('available', 'issued') NOT NULL DEFAULT 'available',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_books_isbn` (`isbn`),
  KEY `idx_books_status` (`status`),
  KEY `idx_books_genre` (`genre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `loans` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `book_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `issued_by` INT UNSIGNED NULL,
  `issued_at` DATE NOT NULL,
  `due_at` DATE NOT NULL,
  `returned_at` DATE NULL DEFAULT NULL,
  `status` ENUM('active', 'returned') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  KEY `idx_loans_book` (`book_id`),
  KEY `idx_loans_user` (`user_id`),
  KEY `idx_loans_status_due` (`status`, `due_at`),
  CONSTRAINT `fk_loans_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_loans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_loans_issued_by` FOREIGN KEY (`issued_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `loan_requests` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `book_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `processed_at` TIMESTAMP NULL DEFAULT NULL,
  `processed_by` INT UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_req_status` (`status`),
  KEY `idx_req_user` (`user_id`),
  KEY `idx_req_book` (`book_id`),
  CONSTRAINT `fk_req_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_req_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_req_proc` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Пользователи (пароль администратора: Admin123!, пароль читателей: Reader123!)
-- Хеши будут перегенерированы стандартной функцией password_hash при развертывании или используются ниже (bcrypt)
INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `card_number`) VALUES
(1, 'Администратор', 'admin@library.ru', '$2y$10$IpIOdkQfyskJo7k9IhM6te/txf/CofFpPdJb3nGoeBl2FH0BZ1F6S', 'admin', '10001'),
(2, 'Петров Иван', 'petrov@library.ru', '$2y$10$Qrks/.ekHpJ4BZ9/JuUhpeR7DJWGlq2kpaMh3xN3sDC.bjxRXP2Vy', 'reader', '12345'),
(3, 'Сидорова Мария', 'sidorova@library.ru', '$2y$10$Qrks/.ekHpJ4BZ9/JuUhpeR7DJWGlq2kpaMh3xN3sDC.bjxRXP2Vy', 'reader', '12346'),
(4, 'Козлов Алексей', 'kozlov@library.ru', '$2y$10$Qrks/.ekHpJ4BZ9/JuUhpeR7DJWGlq2kpaMh3xN3sDC.bjxRXP2Vy', 'reader', '12347');

-- Каталог книг (8 позиций по макету)
INSERT INTO `books` (`id`, `title`, `author`, `genre`, `isbn`, `cover_key`, `description`, `status`) VALUES
(1, '1984', 'Джордж Оруэлл', 'Антиутопия', '978-5-17-080115-2', 'open_book', 'Классический роман-антиутопия о тоталитарном обществе и свободе мысли.', 'available'),
(2, 'Мастер и Маргарита', 'Михаил Булгаков', 'Классика', '978-5-17-098825-6', 'book_stack', 'Знаменитый роман о Москве 1930-х годов, любви и вечных ценностях.', 'issued'),
(3, 'Гарри Поттер', 'Дж. К. Роулинг', 'Фэнтези', '978-5-389-07435-4', 'magic_book', 'История о юном волшебнике и его обучении в школе чародейства и волшебства.', 'available'),
(4, 'Война и мир', 'Лев Толстой', 'Классика', '978-5-17-982345-1', 'red_book', 'Роман-эпопея, охватывающий события эпохи войн против Наполеона.', 'available'),
(5, 'Три товарища', 'Эрих Мария Ремарк', 'Проза', '978-5-17-090123-4', 'green_book', 'История о дружбе, верности и любви в непростое послевоенное время.', 'issued'),
(6, 'Алхимик', 'Пауло Коэльо', 'Философия', '978-5-17-087654-3', 'alchemist', 'Философская притча о поиске своего предназначения и пути к мечте.', 'available'),
(7, 'Убить пересмешника', 'Харпер Ли', 'Классика', '978-5-17-091234-5', 'bird_book', 'Пронзительный роман о справедливости, сострадании и взрослении.', 'available'),
(8, 'Дюна', 'Фрэнк Герберт', 'Фантастика', '978-5-17-095432-1', 'dune_cactus', 'Эпическая научно-фантастическая сага о пустынной планете Арракис.', 'issued');

-- Активные выдачи (3 выданные книги, из них 1 просрочена на 5 дней)
INSERT INTO `loans` (`book_id`, `user_id`, `issued_by`, `issued_at`, `due_at`, `status`) VALUES
(2, 2, 1, DATE_SUB(CURDATE(), INTERVAL 19 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'active'),
(5, 3, 1, DATE_SUB(CURDATE(), INTERVAL 4 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'active'),
(8, 1, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 11 DAY), 'active');

-- Входящая заявка от читателя на свободную книгу
INSERT INTO `loan_requests` (`book_id`, `user_id`, `status`) VALUES
(4, 4, 'pending');
