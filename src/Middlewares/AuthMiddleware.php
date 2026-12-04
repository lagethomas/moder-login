<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Core\MiddlewareInterface;

/**
 * Bloqueia rotas privadas para visitantes.
 */
final class AuthMiddleware implements MiddlewareInterface
{
    public function handle(): void
    {
        if (session('user_id') === null) {
            flash('error', 'Faça login para continuar.');
            redirect('/login');
            exit;
        }
    }
}
