<?php
/**
 * Página: recuperação de senha.
 *
 * O envio sempre retorna a mesma mensagem, exista ou não o e-mail,
 * para evitar enumeração de usuários.
 */
$title = 'Recuperar senha';
$page = 'auth.forgot-password';
$errors = $errors ?? [];
$old = $old ?? [];
$sent = $sent ?? false;
$cardState = $errors !== [] ? ' is-error' : ($sent ? ' is-success' : '');

require BASE_PATH . '/src/Views/layouts/public_header.php';
?>
<section class="card auth-card<?= e($cardState) ?>" aria-labelledby="auth-title">
    <?php require BASE_PATH . '/src/Views/partials/auth/theme-toggle.php'; ?>
    <div class="card-body">
        <?php require BASE_PATH . '/src/Views/partials/auth/avatar.php'; ?>

        <header class="auth-header">
            <h1 class="page-title" id="auth-title"><?= e($sent ? 'Verifique seu e-mail' : 'Recuperar senha') ?></h1>
            <p class="text-secondary"><?= e($sent ? 'Se o endereço estiver cadastrado, enviaremos um link para redefinir sua senha.' : 'Informe seu e-mail para receber as instruções de recuperação.') ?></p>
        </header>

        <?php if ($sent): ?>
            <div class="empty-state">
                <i class="ph ph-envelope-simple empty-state-icon" aria-hidden="true"></i>
                <h2 class="empty-state-title">Link enviado</h2>
                <p class="empty-state-desc">Confira sua caixa de entrada e a pasta de spam.</p>
                <a href="/login" class="btn btn-secondary mt-3">Voltar para o login</a>
            </div>
        <?php else: ?>
            <form method="POST" action="/recuperar-senha" class="auth-form">
                <?= csrf_field() ?>
                <?php require BASE_PATH . '/src/Views/partials/auth/feedback.php'; ?>

                <div class="form-group">
                    <label class="form-label" for="email">
                        E-mail <span class="required" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="<?= e($old['email'] ?? '') ?>"
                        autocomplete="email"
                        required
                        aria-required="true"
                        <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>
                    >
                    <?php if (isset($errors['email'])): ?>
                        <p class="form-error" id="email-error">
                            <i class="ph ph-warning-circle" aria-hidden="true"></i>
                            <?= e($errors['email']) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-block auth-submit" data-loading>
                        <span class="btn-label">Enviar instruções</span>
                        <span class="spinner spinner-sm" hidden aria-hidden="true"></span>
                    </button>
                </div>
            </form>
        <?php endif; ?>

        <footer class="auth-footer">
            <p class="text-secondary">
                Lembrou a senha?
                <a href="/login" class="text-brand">Voltar para o login</a>
            </p>
        </footer>
    </div>
</section>
<?php require BASE_PATH . '/src/Views/layouts/public_footer.php'; ?>
