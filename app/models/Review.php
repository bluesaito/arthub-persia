<?php
require_once ROOT_PATH . '/app/core/Model.php';

class Review extends Model
{
    protected string $table = 'reviews';

    public function forArtist(int $artistId): array
    {
        return $this->query(
            "SELECT r.*, u.full_name AS client_name FROM reviews r
             JOIN users u ON u.id = r.client_id
             WHERE r.artist_id = :aid ORDER BY r.created_at DESC",
            ['aid' => $artistId]
        );
    }

    public function create(array $data): int
    {
        $id = $this->insert($data);
        $this->recalculateRating($data['artist_id']);
        return $id;
    }

    private function recalculateRating(int $artistId): void
    {
        $row = $this->queryOne(
            "SELECT AVG(rating) AS avg_r, COUNT(*) AS cnt FROM reviews WHERE artist_id = :aid",
            ['aid' => $artistId]
        );
        $stmt = $this->db->prepare(
            "UPDATE artist_profiles SET rating_avg = :avg, rating_count = :cnt WHERE user_id = :aid"
        );
        $stmt->execute([
            'avg' => round((float)($row['avg_r'] ?? 0), 2),
            'cnt' => (int)($row['cnt'] ?? 0),
            'aid' => $artistId,
        ]);
    }
}
