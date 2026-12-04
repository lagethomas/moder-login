<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Core\MiddlewareInterface;

/**
 * Mantém usuários autenticados fora das telas públicas de autenticação.
 */
final class GuestMiddleware implements MiddlewareInterface
{
    public function handle(): void
    {
        if (session('user_id') !== null) {
            redirect('/dashboard');
            exit;
        }
    }
}
