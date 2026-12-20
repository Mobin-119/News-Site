-- ساخت جدول‌های سایت خبری (پس از ساخت و انتخاب دیتابیس news_site اجرا شود)

CREATE TABLE news (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(100) NOT NULL,
  category     VARCHAR(20)  NOT NULL,
  body         TEXT         NOT NULL,
  author_email VARCHAR(100) NOT NULL,
  source       VARCHAR(255) NOT NULL DEFAULT '',
  important    TINYINT      NOT NULL DEFAULT 0,
  created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(50)  NOT NULL,
  email         VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  gender        VARCHAR(10)  NOT NULL,
  interests     VARCHAR(255) NOT NULL DEFAULT '',
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
