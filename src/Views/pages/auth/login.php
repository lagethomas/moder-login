<?php
/**
 * Página: login.
 *
 * A validação de formato é nativa (HTML5); a validação de credenciais é server-side.
 * Estados previstos: erro (feedback + campos), carregando (botão data-loading) e
 * desabilitado (botão durante o envio).
 */
$title = 'Acesso ao sistema';
$page = 'auth.login';
$errors = $errors ?? [];
$old = $old ?? [];
$cardState = $errors !== [] ? ' is-error' : '';

require BASE_PATH . '/src/Views/layouts/public_header.php';
?>
<section class="card auth-card<?= e($cardState) ?>" aria-labelledby="auth-title">
    <?php require BASE_PATH . '/src/Views/partials/auth/theme-toggle.php'; ?>
    <div class="card-body">
        <?php require BASE_PATH . '/src/Views/partials/auth/avatar.php'; ?>

        <header class="auth-header">
            <h1 class="page-title" id="auth-title">Boas-vindas de volta</h1>
            <p class="text-secondary">Insira suas credenciais para acessar sua conta.</p>
        </header>

        <form method="POST" action="/login" class="auth-form">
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

            <div class="form-group">
                <div class="auth-label-row">
                    <label class="form-label" for="password">
                        Senha <span class="required" aria-hidden="true">*</span>
                    </label>
                    <a href="/recuperar-senha" class="text-brand">Esqueceu a senha?</a>
                </div>
                <div class="input-icon-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        autocomplete="current-password"
                        required
                        aria-required="true"
                        <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="password-error"' : '' ?>
                    >
                    <button
                        type="button"
                        class="btn btn-sm btn-icon auth-password-toggle"
                        data-action="toggle-password"
                        aria-label="Mostrar senha"
                        aria-pressed="false"
                    >
                        <i class="ph ph-eye icon-sm" aria-hidden="true"></i>
                    </button>
                </div>
                <?php if (isset($errors['password'])): ?>
                    <p class="form-error" id="password-error">
                        <i class="ph ph-warning-circle" aria-hidden="true"></i>
                        <?= e($errors['password']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block auth-submit" data-loading>
                    <span class="btn-label">Entrar no sistema</span>
                    <span class="spinner spinner-sm" hidden aria-hidden="true"></span>
                </button>
            </div>
        </form>

        <footer class="auth-footer">
            <p class="text-secondary">
                Ainda não possui cadastro?
                <a href="/criar-conta" class="text-brand">Criar conta gratuita</a>
            </p>
        </footer>
    </div>
</section>
<?php require BASE_PATH . '/src/Views/layouts/public_footer.php'; ?>
