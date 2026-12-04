<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Recuperação e redefinição de senha.
 *
 * Regras de segurança:
 * - resposta genérica no envio (não revelar se o e-mail existe);
 * - token armazenado apenas como hash, com validade e uso único;
 * - redefinição sempre por POST com CSRF.
 */
final class PasswordResetController extends Controller
{
    public function showRequest(): void
    {
        $this->render('auth/forgot-password', [
            'title'  => 'Recuperar senha',
            'page'   => 'auth.forgot-password',
            'errors' => [],
            'old'    => [],
        ]);
    }

    public function send(): void
    {
        // TODO: sanitizar e-mail, gerar token com SecurityHelper::generateToken(32),
        // salvar apenas o hash em password_reset_tokens com expiração e enviar o link.
        // Renderizar a mesma resposta mesmo se o e-mail não existir.
        $this->render('auth/forgot-password', [
            'title'  => 'Recuperar senha',
            'page'   => 'auth.forgot-password',
            'errors' => [],
            'old'    => [],
            'sent'   => true,
        ]);
    }

    public function showReset(string $token): void
    {
        $this->render('auth/reset-password', [
            'title'  => 'Redefinir senha',
            'page'   => 'auth.reset-password',
            'token'  => $token,
            'errors' => [],
        ]);
    }

    public function reset(): void
    {
        // TODO: validar token (hash + expiração + uso único), confirmar as senhas,
        // atualizar o hash Argon2id e invalidar todos os tokens do usuário.
        //
        // Em sucesso: flash('status', 'Senha redefinida. Faça login novamente.') e redirect('/login').
    }
}
