<?php
require_once ROOT_PATH . '/app/core/Model.php';

/**
 * برای جلوگیری از حمله‌ی Brute-force روی فرم ورود:
 * هر تلاش ناموفق ثبت می‌شود و اگر یک IP در بازه‌ی زمانی کوتاه
 * بیش از حد مجاز تلاش ناموفق داشته باشد، موقتاً مسدود می‌شود.
 */
class LoginAttempt extends Model
{
    protected string $table = 'login_attempts';

    public const MAX_ATTEMPTS   = 5;
    public const WINDOW_MINUTES = 15;

    public function recentFailedCount(string $ip): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) c FROM login_attempts
             WHERE ip_address = :ip AND created_at >= (NOW() - INTERVAL :mins MINUTE)"
        );
        $stmt->bindValue(':ip', $ip);
        $stmt->bindValue(':mins', self::WINDOW_MINUTES, PDO::PARAM_INT);
        $stmt->execute();
        return (int) ($stmt->fetch()['c'] ?? 0);
    }

    public function recordFailure(string $ip, string $identifier): void
    {
        $this->insert(['ip_address' => $ip, 'identifier' => mb_substr($identifier, 0, 150)]);
    }

    public function clearFor(string $ip): void
    {
        $stmt = $this->db->prepare("DELETE FROM login_attempts WHERE ip_address = :ip");
        $stmt->execute(['ip' => $ip]);
    }
}
