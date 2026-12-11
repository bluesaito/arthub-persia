<?php
/**
 * کلاس اتصال به دیتابیس (Singleton PDO)
 */
class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                if (APP_ENV === 'development') {
                    die('خطای اتصال به دیتابیس: ' . $e->getMessage());
                }
                die('خطا در اتصال به سرور. لطفاً بعداً تلاش کنید.');
            }
        }
        return self::$instance;
    }
}
