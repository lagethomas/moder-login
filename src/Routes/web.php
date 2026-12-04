<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\PasswordResetController;
use App\Controllers\RegisterController;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\CsrfMiddleware;
use App\Middlewares\GuestMiddleware;

/**
 * Rotas públicas de autenticação.
 *
 * Formato: [método, caminho, [controller, ação], [middlewares]].
 */
return [
    // Login
    ['GET', '/login', [AuthController::class, 'showLogin'], [GuestMiddleware::class]],
    ['POST', '/login', [AuthController::class, 'login'], [GuestMiddleware::class, CsrfMiddleware::class]],

    // Logout (sempre POST para exigir CSRF)
    ['POST', '/logout', [AuthController::class, 'logout'], [AuthMiddleware::class, CsrfMiddleware::class]],

    // Recuperação de senha
    ['GET', '/recuperar-senha', [PasswordResetController::class, 'showRequest'], [GuestMiddleware::class]],
    ['POST', '/recuperar-senha', [PasswordResetController::class, 'send'], [GuestMiddleware::class, CsrfMiddleware::class]],

    // Redefinição de senha
    ['GET', '/redefinir-senha/{token}', [PasswordResetController::class, 'showReset'], [GuestMiddleware::class]],
    ['POST', '/redefinir-senha', [PasswordResetController::class, 'reset'], [GuestMiddleware::class, CsrfMiddleware::class]],

    // Criação de conta
    ['GET', '/criar-conta', [RegisterController::class, 'show'], [GuestMiddleware::class]],
    ['POST', '/criar-conta', [RegisterController::class, 'store'], [GuestMiddleware::class, CsrfMiddleware::class]],
];
