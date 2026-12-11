<?php
require_once ROOT_PATH . '/app/core/Model.php';

class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): array|false
    {
        return $this->queryOne("SELECT * FROM users WHERE email = :email LIMIT 1", ['email' => $email]);
    }

    public function findByUsername(string $username): array|false
    {
        return $this->queryOne("SELECT * FROM users WHERE username = :u LIMIT 1", ['u' => $username]);
    }

    public function emailExists(string $email): bool
    {
        return (bool) $this->findByEmail($email);
    }

    public function usernameExists(string $username): bool
    {
        return (bool) $this->findByUsername($username);
    }

    public function register(array $data): int
    {
        $data['password_hash'] = password_hash($data['password_hash'], PASSWORD_DEFAULT);
        return $this->insert($data);
    }

    public function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }

    public function updateLastLogin(int $id): void
    {
        $this->update($id, ['last_login_at' => date('Y-m-d H:i:s')]);
    }
}
