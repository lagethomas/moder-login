<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Repository;

/**
 * Usuário autenticável.
 *
 * Toda consulta deve usar prepared statements. O hash de senha é Argon2id,
 * gerado e verificado por App\Helpers\SecurityHelper.
 */
final class User extends Repository
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        // TODO: SELECT ... WHERE email = :email LIMIT 1 (prepared statement).
        return null;
    }

    public function emailExists(string $email): bool
    {
        // TODO: SELECT 1 ... WHERE email = :email LIMIT 1.
        return false;
    }

    public function create(array $data): int
    {
        // TODO: INSERT com name, email, password_hash e created_at.
        return 0;
    }

    public function updatePassword(int $userId, string $passwordHash): void
    {
        // TODO: UPDATE users SET password_hash = :hash, updated_at = NOW() WHERE id = :id.
    }
}
