<?php
require_once ROOT_PATH . '/app/core/Model.php';

class OAuthAccount extends Model
{
    protected string $table = 'oauth_accounts';

    public function findByProvider(string $provider, string $providerUserId): array|false
    {
        return $this->queryOne(
            "SELECT * FROM oauth_accounts WHERE provider = :p AND provider_user_id = :pid LIMIT 1",
            ['p' => $provider, 'pid' => $providerUserId]
        );
    }

    public function link(int $userId, string $provider, string $providerUserId): void
    {
        $this->insert([
            'user_id'          => $userId,
            'provider'         => $provider,
            'provider_user_id' => $providerUserId,
        ]);
    }
}
