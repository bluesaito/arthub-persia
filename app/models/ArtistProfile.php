<?php
require_once ROOT_PATH . '/app/core/Model.php';

class ArtistProfile extends Model
{
    protected string $table = 'artist_profiles';
    protected string $primaryKey = 'user_id';

    public function findByUserId(int $userId): array|false
    {
        return $this->find($userId);
    }

    public function createDefault(int $userId): void
    {
        $this->insert([
            'user_id' => $userId,
            'commission_status' => 'closed',
        ]);
    }

    /**
     * جستجوی پیشرفته آرتیست‌ها بر اساس سبک، وضعیت کمیسیون و متن آزاد
     */
    public function search(array $filters): array
    {
        $sql = "SELECT ap.*, u.full_name, u.username, u.avatar_path
                FROM artist_profiles ap
                JOIN users u ON u.id = ap.user_id
                LEFT JOIN artist_styles ast ON ast.artist_id = ap.user_id
                LEFT JOIN art_styles st ON st.id = ast.style_id
                WHERE u.status = 'active'";
        $params = [];

        if (!empty($filters['style_id'])) {
            $sql .= " AND ast.style_id = :style_id";
            $params['style_id'] = $filters['style_id'];
        }
        if (!empty($filters['commission_status'])) {
            $sql .= " AND ap.commission_status = :cstatus";
            $params['cstatus'] = $filters['commission_status'];
        }
        if (!empty($filters['q'])) {
            $sql .= " AND (u.full_name LIKE :q1 OR ap.headline LIKE :q2 OR ap.display_name LIKE :q3)";
            $params['q1'] = $params['q2'] = $params['q3'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND ap.base_price <= :max_price";
            $params['max_price'] = $filters['max_price'];
        }

        $sql .= " GROUP BY ap.user_id ORDER BY ap.is_featured DESC, ap.rating_avg DESC LIMIT 60";

        return $this->query($sql, $params);
    }

    public function featured(int $limit = 8): array
    {
        return $this->query(
            "SELECT ap.*, u.full_name, u.username, u.avatar_path
             FROM artist_profiles ap JOIN users u ON u.id = ap.user_id
             WHERE u.status = 'active'
             ORDER BY ap.is_featured DESC, ap.rating_avg DESC LIMIT :lim",
            ['lim' => $limit]
        );
    }

    public function stylesFor(int $artistId): array
    {
        return $this->query(
            "SELECT st.* FROM art_styles st
             JOIN artist_styles ast ON ast.style_id = st.id
             WHERE ast.artist_id = :aid",
            ['aid' => $artistId]
        );
    }
}
