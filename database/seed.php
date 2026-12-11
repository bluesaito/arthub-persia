<?php
/**
 * ساخت کاربر ادمین پیش‌فرض
 * اجرا: php database/seed.php
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

$db = Database::getConnection();

$adminEmail = 'admin@arthubpersia.test';
$adminPass  = 'ChangeMe123!'; // بلافاصله بعد از اولین ورود تغییر دهید

$exists = $db->prepare("SELECT id FROM users WHERE email = :e");
$exists->execute(['e' => $adminEmail]);

if ($exists->fetch()) {
    echo "کاربر ادمین از قبل وجود دارد.\n";
} else {
    $stmt = $db->prepare(
        "INSERT INTO users (role, full_name, username, email, password_hash, status)
         VALUES ('admin', 'مدیر سیستم', 'admin', :email, :hash, 'active')"
    );
    $stmt->execute([
        'email' => $adminEmail,
        'hash'  => password_hash($adminPass, PASSWORD_DEFAULT),
    ]);
    echo "کاربر ادمین ساخته شد.\n";
    echo "ایمیل: {$adminEmail}\nرمز عبور: {$adminPass}\n";
    echo "⚠ لطفاً بلافاصله بعد از ورود رمز را تغییر دهید.\n";
}
