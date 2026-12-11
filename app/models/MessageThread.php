<?php
require_once ROOT_PATH . '/app/core/Model.php';

/**
 * مدیریت مکالمات و پیام‌ها (سیستم پیام ساده)
 */
class MessageThread extends Model
{
    protected string $table = 'conversations';

    public function findOrCreate(int $userA, int $userB, ?int $orderId = null): int
    {
        [$u1, $u2] = $userA < $userB ? [$userA, $userB] : [$userB, $userA];

        $existing = $this->queryOne(
            "SELECT id FROM conversations WHERE user_one_id = :u1 AND user_two_id = :u2 AND
             (order_id <=> :oid) LIMIT 1",
            ['u1' => $u1, 'u2' => $u2, 'oid' => $orderId]
        );
        if ($existing) return (int) $existing['id'];

        return $this->insert([
            'user_one_id' => $u1,
            'user_two_id' => $u2,
            'order_id'    => $orderId,
        ]);
    }

    public function forUser(int $userId): array
    {
        return $this->query(
            "SELECT c.*, 
                    IF(c.user_one_id = :uid1, u2.full_name, u1.full_name) AS other_name,
                    IF(c.user_one_id = :uid2, c.user_two_id, c.user_one_id) AS other_id
             FROM conversations c
             JOIN users u1 ON u1.id = c.user_one_id
             JOIN users u2 ON u2.id = c.user_two_id
             WHERE c.user_one_id = :uid3 OR c.user_two_id = :uid4
             ORDER BY c.last_message_at DESC",
            ['uid1' => $userId, 'uid2' => $userId, 'uid3' => $userId, 'uid4' => $userId]
        );
    }

    public function sendMessage(int $conversationId, int $senderId, string $body, ?string $attachmentPath = null): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO messages (conversation_id, sender_id, body, attachment_path) VALUES (:c, :s, :b, :a)"
        );
        $stmt->execute(['c' => $conversationId, 's' => $senderId, 'b' => $body, 'a' => $attachmentPath]);
        $msgId = (int) $this->db->lastInsertId();

        $upd = $this->db->prepare("UPDATE conversations SET last_message_at = NOW() WHERE id = :id");
        $upd->execute(['id' => $conversationId]);

        return $msgId;
    }

    public function messagesFor(int $conversationId): array
    {
        return $this->query(
            "SELECT m.*, u.full_name AS sender_name FROM messages m
             JOIN users u ON u.id = m.sender_id
             WHERE m.conversation_id = :cid ORDER BY m.created_at ASC",
            ['cid' => $conversationId]
        );
    }
}
