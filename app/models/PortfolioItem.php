<?php
require_once ROOT_PATH . '/app/core/Model.php';

class PortfolioItem extends Model
{
    protected string $table = 'portfolio_items';

    public function forArtist(int $artistId): array
    {
        return $this->query(
            "SELECT * FROM portfolio_items WHERE artist_id = :aid ORDER BY sort_order ASC, created_at DESC",
            ['aid' => $artistId]
        );
    }
}
