<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Repository;

/**
 * Tokens de recuperação de senha.
 *
 * O token em texto puro nunca é persistido: apenas o hash SHA-256.
 */
final class PasswordResetToken extends Repository
{
    protected string $table = 'password_reset_tokens';

    public function createForUser(int $userId, string $tokenHash, string $expiresAt): void
    {
        // TODO: invalidar tokens anteriores e INSERT do novo hash com expires_at.
    }

    public function findValid(string $tokenHash): ?array
    {
        // TODO: SELECT ... WHERE token_hash = :hash AND expires_at > NOW() AND used_at IS NULL.
        return null;
    }

    public function consume(int $id): void
    {
        // TODO: UPDATE ... SET used_at = NOW() WHERE id = :id.
    }

    public function deleteForUser(int $userId): void
    {
        // TODO: DELETE FROM password_reset_tokens WHERE user_id = :user_id.
    }
}
