-- ============================================================
-- ArtHub Persia — جدول محافظت در برابر حمله Brute-force روی ورود
-- از طریق phpMyAdmin > Import روی همون دیتابیس فعلی اجرا کن.
-- ============================================================
CREATE TABLE IF NOT EXISTS login_attempts (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip_address   VARCHAR(45)  NOT NULL,
  identifier   VARCHAR(150) NOT NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_login_attempts_ip_time (ip_address, created_at)
) ENGINE=InnoDB;
