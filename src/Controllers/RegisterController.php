<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Criação de conta pública.
 *
 * A validação server-side é obrigatória: nome, e-mail único, senha e confirmação.
 * A senha é persistida exclusivamente via SecurityHelper::hashPassword() (Argon2id).
 */
final class RegisterController extends Controller
{
    public function show(): void
    {
        $this->render('auth/register', [
            'title'  => 'Criar conta',
            'page'   => 'auth.register',
            'errors' => [],
            'old'    => [],
        ]);
    }

    public function store(): void
    {
        // TODO: sanitizar entrada, validar nome/e-mail/senha/confirmação,
        // verificar e-mail único, criar usuário com hash Argon2id e redirecionar para /login.
        //
        // Em erro: renderizar 'auth/register' com $errors e $old preenchidos.
    }
}
