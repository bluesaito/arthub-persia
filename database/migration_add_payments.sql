-- ============================================================
-- ArtHub Persia — افزودن قابلیت پرداخت (زرین‌پال)
-- این فایل رو فقط یک‌بار، از طریق phpMyAdmin > Import، روی
-- همون دیتابیسی که قبلاً install.sql رو توش زدی اجرا کن.
-- ============================================================

ALTER TABLE orders
  ADD COLUMN IF NOT EXISTS payment_status ENUM('unpaid','paid') NOT NULL DEFAULT 'unpaid' AFTER status;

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
