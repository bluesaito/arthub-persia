-- ============================================================
-- ArtHub Persia — Database Schema (Phase 1)
-- Engine: MySQL 8+ / InnoDB / utf8mb4 (فارسی کامل پشتیبانی می‌شود)
-- ============================================================

-- ------------------------------------------------------------
-- 1) users  — هسته احراز هویت برای هر دو نقش (مشتری/آرتیست) + ادمین
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role              ENUM('client','artist','admin') NOT NULL DEFAULT 'client',
  full_name         VARCHAR(100)  NOT NULL,
  username          VARCHAR(50)   NOT NULL UNIQUE,
  email             VARCHAR(150)  NOT NULL UNIQUE,
  password_hash     VARCHAR(255)  NOT NULL,
  avatar_path       VARCHAR(255)  NULL,
  bio               TEXT          NULL,
  status            ENUM('active','suspended','pending') NOT NULL DEFAULT 'active',
  email_verified_at DATETIME NULL,
  last_login_at     DATETIME NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_role (role),
  INDEX idx_users_status (status)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2) artist_profiles — اطلاعات تکمیلی مخصوص آرتیست‌ها (1-به-1 با users)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS artist_profiles (
  user_id             BIGINT UNSIGNED PRIMARY KEY,
  display_name        VARCHAR(100) NULL,
  headline             VARCHAR(180) NULL,          -- مثال: «طراح کانسپت کاراکتر»
  commission_status    ENUM('open','limited','closed') NOT NULL DEFAULT 'closed',
  commission_note      VARCHAR(255) NULL,           -- توضیح کوتاه وضعیت
  base_price           DECIMAL(10,2) NULL,
  currency             VARCHAR(10) DEFAULT 'IRT',
  turnaround_days      SMALLINT UNSIGNED NULL,
  portfolio_views      INT UNSIGNED NOT NULL DEFAULT 0,
  rating_avg           DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  rating_count         INT UNSIGNED NOT NULL DEFAULT 0,
  social_links_json    JSON NULL,                   -- {instagram, telegram, website, ...}
  is_featured          TINYINT(1) NOT NULL DEFAULT 0,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_artist_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_artist_commission (commission_status),
  INDEX idx_artist_featured (is_featured)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3) art_styles — دسته‌بندی سبک‌های هنری (برای جستجوی پیشرفته)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS art_styles (
  id      SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name    VARCHAR(60) NOT NULL UNIQUE,      -- مثال: «کاراکتر»، «چیبی»، «رئال»، «پیکسل‌آرت»
  slug    VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- رابطه چند-به-چند بین آرتیست و سبک‌هایی که کار می‌کند
CREATE TABLE IF NOT EXISTS artist_styles (
  artist_id  BIGINT UNSIGNED NOT NULL,
  style_id   SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (artist_id, style_id),
  CONSTRAINT fk_as_artist FOREIGN KEY (artist_id) REFERENCES artist_profiles(user_id) ON DELETE CASCADE,
  CONSTRAINT fk_as_style  FOREIGN KEY (style_id)  REFERENCES art_styles(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4) portfolio_items — نمونه‌کارهای هر آرتیست
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS portfolio_items (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  artist_id    BIGINT UNSIGNED NOT NULL,
  title        VARCHAR(150) NOT NULL,
  description  TEXT NULL,
  image_path   VARCHAR(255) NOT NULL,
  style_id     SMALLINT UNSIGNED NULL,
  is_nsfw      TINYINT(1) NOT NULL DEFAULT 0,
  sort_order   INT NOT NULL DEFAULT 0,
  views        INT UNSIGNED NOT NULL DEFAULT 0,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_portfolio_artist FOREIGN KEY (artist_id) REFERENCES artist_profiles(user_id) ON DELETE CASCADE,
  CONSTRAINT fk_portfolio_style  FOREIGN KEY (style_id)  REFERENCES art_styles(id) ON DELETE SET NULL,
  INDEX idx_portfolio_artist (artist_id),
  INDEX idx_portfolio_style (style_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5) orders — سفارش‌های کمیسیون بین مشتری و آرتیست
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
  id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id      BIGINT UNSIGNED NOT NULL,
  artist_id      BIGINT UNSIGNED NOT NULL,
  title          VARCHAR(150) NOT NULL,
  description    TEXT NOT NULL,
  reference_note TEXT NULL,
  price          DECIMAL(10,2) NOT NULL,
  currency       VARCHAR(10) NOT NULL DEFAULT 'IRT',
  status         ENUM('pending','accepted','in_progress','revision','delivered','completed','cancelled','rejected')
                 NOT NULL DEFAULT 'pending',
  payment_status ENUM('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  deadline_at    DATE NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_order_client FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_artist FOREIGN KEY (artist_id) REFERENCES artist_profiles(user_id) ON DELETE CASCADE,
  INDEX idx_order_status (status),
  INDEX idx_order_client (client_id),
  INDEX idx_order_artist (artist_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- login_attempts — محافظت در برابر حمله Brute-force روی فرم ورود
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS login_attempts (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip_address   VARCHAR(45)  NOT NULL,
  identifier   VARCHAR(150) NOT NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_login_attempts_ip_time (ip_address, created_at)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- oauth_accounts — ورود با گوگل / X / تلگرام / اینستاگرام
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS oauth_accounts (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id           BIGINT UNSIGNED NOT NULL,
  provider          VARCHAR(20) NOT NULL,
  provider_user_id  VARCHAR(191) NOT NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_oauth_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY uniq_provider_account (provider, provider_user_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- payments — تراکنش‌های پرداخت از طریق درگاه (زرین‌پال)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS payments (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id     BIGINT UNSIGNED NOT NULL,
  authority    VARCHAR(64)  NULL,
  ref_id       VARCHAR(64)  NULL,
  amount_rial  BIGINT UNSIGNED NOT NULL,
  status       ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_payment_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  INDEX idx_payment_order (order_id),
  INDEX idx_payment_authority (authority)
) ENGINE=InnoDB;

-- تاریخچه تغییر وضعیت سفارش (برای شفافیت و پیگیری)
CREATE TABLE IF NOT EXISTS order_status_log (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id    BIGINT UNSIGNED NOT NULL,
  old_status  VARCHAR(30) NULL,
  new_status  VARCHAR(30) NOT NULL,
  changed_by  BIGINT UNSIGNED NOT NULL,
  note        VARCHAR(255) NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_log_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_log_user  FOREIGN KEY (changed_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- فایل‌های تحویلی سفارش (پیش‌نمایش/نسخه نهایی)
CREATE TABLE IF NOT EXISTS order_deliverables (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id    BIGINT UNSIGNED NOT NULL,
  file_path   VARCHAR(255) NOT NULL,
  is_final    TINYINT(1) NOT NULL DEFAULT 0,
  uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_deliv_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6) conversations / messages — سیستم پیام‌رسانی ساده
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS conversations (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_one_id   BIGINT UNSIGNED NOT NULL,
  user_two_id   BIGINT UNSIGNED NOT NULL,
  order_id      BIGINT UNSIGNED NULL,          -- در صورت مرتبط بودن با یک سفارش خاص
  last_message_at DATETIME NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_conv_u1 FOREIGN KEY (user_one_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_conv_u2 FOREIGN KEY (user_two_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_conv_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
  UNIQUE KEY uq_conv_pair_order (user_one_id, user_two_id, order_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  conversation_id BIGINT UNSIGNED NOT NULL,
  sender_id       BIGINT UNSIGNED NOT NULL,
  body            TEXT NOT NULL,
  attachment_path VARCHAR(255) NULL,
  is_read         TINYINT(1) NOT NULL DEFAULT 0,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_msg_conv   FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
  CONSTRAINT fk_msg_sender FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_msg_conv (conversation_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7) reviews — نظر و امتیاز مشتری به آرتیست (پس از تکمیل سفارش)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS reviews (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id    BIGINT UNSIGNED NOT NULL UNIQUE,
  client_id   BIGINT UNSIGNED NOT NULL,
  artist_id   BIGINT UNSIGNED NOT NULL,
  rating      TINYINT UNSIGNED NOT NULL,      -- 1 تا 5
  comment     TEXT NULL,
  artist_reply TEXT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_review_order  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_review_client FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_review_artist FOREIGN KEY (artist_id) REFERENCES artist_profiles(user_id) ON DELETE CASCADE,
  CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5),
  INDEX idx_review_artist (artist_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 8) admin_logs — رصد اقدامات ادمین برای شفافیت
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_logs (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id    BIGINT UNSIGNED NOT NULL,
  action      VARCHAR(100) NOT NULL,     -- مثال: suspend_user, delete_review, force_status
  target_type VARCHAR(50)  NOT NULL,     -- user / order / review / portfolio_item
  target_id   BIGINT UNSIGNED NOT NULL,
  note        VARCHAR(255) NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_adminlog_admin FOREIGN KEY (admin_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Seed داده اولیه سبک‌های هنری رایج
-- ------------------------------------------------------------
INSERT IGNORE INTO art_styles (name, slug) VALUES
 ('کاراکتر', 'character'),
 ('چیبی', 'chibi'),
 ('رئال / نیمه‌رئال', 'realistic'),
 ('آنیمه / مانگا', 'anime-manga'),
 ('پیکسل آرت', 'pixel-art'),
 ('کانسپت آرت', 'concept-art'),
 ('طراحی لوگو و برندینگ', 'branding'),
 ('نقاشی دیجیتال', 'digital-painting'),
 ('طراحی خط و کالیگرافی', 'calligraphy'),
 ('کمیک / استوری‌بورد', 'comic-storyboard');

-- ------------------------------------------------------------
-- کاربر ادمین پیش‌فرض — آماده برای ورود، نیازی به اجرای کد نیست
-- ایمیل:  admin@arthubpersia.test
-- رمز:    ChangeMe123!
-- ⚠ بلافاصله بعد از اولین ورود، از بخش پروفایل رمز را تغییر دهید.
-- ------------------------------------------------------------
INSERT IGNORE INTO users (role, full_name, username, email, password_hash, status)
VALUES ('admin', 'مدیر سیستم', 'admin', 'admin@arthubpersia.test',
        '$2b$10$DVAvUaVtJ9SvzV.IutRBKuvwBDSkpvVFj1L9KKFF/NO61zAIooCDC', 'active');
