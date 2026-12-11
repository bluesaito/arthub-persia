<?php
require_once ROOT_PATH . '/app/core/Model.php';

class Order extends Model
{
    protected string $table = 'orders';

    // وضعیت‌های مجاز و ترتیب منطقی گردش‌کار سفارش
    public const STATUSES = [
        'pending'     => 'در انتظار تأیید',
        'accepted'    => 'پذیرفته‌شده',
        'in_progress' => 'در حال انجام',
        'revision'    => 'در حال اصلاح',
        'delivered'   => 'تحویل داده‌شده',
        'completed'   => 'تکمیل‌شده',
        'cancelled'   => 'لغوشده',
        'rejected'    => 'ردشده',
    ];

    public function forClient(int $clientId): array
    {
        return $this->query(
            "SELECT o.*, u.full_name AS artist_name FROM orders o
             JOIN users u ON u.id = o.artist_id
             WHERE o.client_id = :cid ORDER BY o.created_at DESC",
            ['cid' => $clientId]
        );
    }

    public function forArtist(int $artistId): array
    {
        return $this->query(
            "SELECT o.*, u.full_name AS client_name FROM orders o
             JOIN users u ON u.id = o.client_id
             WHERE o.artist_id = :aid ORDER BY o.created_at DESC",
            ['aid' => $artistId]
        );
    }

    public function changeStatus(int $orderId, string $newStatus, int $changedBy, ?string $note = null): void
    {
        $order = $this->find($orderId);
        $this->update($orderId, ['status' => $newStatus]);

        $stmt = $this->db->prepare(
            "INSERT INTO order_status_log (order_id, old_status, new_status, changed_by, note)
             VALUES (:oid, :old, :new, :uid, :note)"
        );
        $stmt->execute([
            'oid'  => $orderId,
            'old'  => $order['status'] ?? null,
            'new'  => $newStatus,
            'uid'  => $changedBy,
            'note' => $note,
        ]);
    }
}
