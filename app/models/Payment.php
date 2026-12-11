<?php
require_once ROOT_PATH . '/app/core/Model.php';

/**
 * هر ردیف یک تلاش برای پرداخت (تراکنش) از طریق زرین‌پال است.
 * یک سفارش می‌تواند چند بار تلاش پرداخت (مثلاً بعد از یک تلاش ناموفق) داشته باشد.
 */
class Payment extends Model
{
    protected string $table = 'payments';

    public function findByAuthority(string $authority): array|false
    {
        return $this->queryOne("SELECT * FROM payments WHERE authority = :a LIMIT 1", ['a' => $authority]);
    }
}
