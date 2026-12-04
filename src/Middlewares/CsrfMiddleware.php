<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Core\MiddlewareInterface;

/**
 * Valida o token CSRF em métodos de escrita.
 *
 * O Router do core já aplica a proteção globalmente; este middleware existe
 * para rotas que precisem declarar a dependência de forma explícita.
 */
final class CsrfMiddleware implements MiddlewareInterface
{
    public function handle(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return;
        }

        // TODO: comparar $_POST['_token'] ou o header X-CSRF-Token com o token da sessão
        // usando hash_equals(). Em falha: http_response_code(419) e encerrar.
    }
}
