-- ============================================================
-- ArtHub Persia — ورود با گوگل / X / تلگرام / اینستاگرام
-- از طریق phpMyAdmin > Import روی همون دیتابیس فعلی اجرا کن.
-- ============================================================
CREATE TABLE IF NOT EXISTS oauth_accounts (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id           BIGINT UNSIGNED NOT NULL,
  provider          VARCHAR(20) NOT NULL,
  provider_user_id  VARCHAR(191) NOT NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_oauth_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY uniq_provider_account (provider, provider_user_id)
) ENGINE=InnoDB;
