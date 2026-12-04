<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Fluxo público de autenticação.
 *
 * Responsabilidades:
 * - exibir a tela de login;
 * - autenticar credenciais com Argon2id;
 * - encerrar a sessão.
 *
 * A validação de CSRF fica no CsrfMiddleware; a sessão deve ser regenerada
 * após o login para prevenir fixação de sessão.
 */
final class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render('auth/login', [
            'title'  => 'Acesso ao sistema',
            'page'   => 'auth.login',
            'errors' => [],
            'old'    => [],
        ]);
    }

    public function login(): void
    {
        // TODO: sanitizar entrada, aplicar rate limit, buscar usuário por e-mail,
        // verificar a senha com SecurityHelper::verifyPassword() e regenerar a sessão.
        //
        // Em falha: flash('error', 'E-mail ou senha inválidos.') e voltar para /login.
        // Em sucesso: session_regenerate_id(true) e redirecionar para /dashboard.
    }

    public function logout(): void
    {
        // TODO: limpar $_SESSION, expirar o cookie de sessão e redirecionar para /login.
    }
}
