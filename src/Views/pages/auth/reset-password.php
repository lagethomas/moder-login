<?php
/**
 * Página: redefinição de senha.
 *
 * O token chega pela rota GET e é reenviado no POST como campo oculto.
 * A validação real do token acontece no controller.
 */
$title = 'Redefinir senha';
$page = 'auth.reset-password';
$errors = $errors ?? [];
$token = $token ?? '';
$cardState = $errors !== [] ? ' is-error' : '';

require BASE_PATH . '/src/Views/layouts/public_header.php';
?>
<section class="card auth-card<?= e($cardState) ?>" aria-labelledby="auth-title">
    <?php require BASE_PATH . '/src/Views/partials/auth/theme-toggle.php'; ?>
    <div class="card-body">
        <?php require BASE_PATH . '/src/Views/partials/auth/avatar.php'; ?>

        <header class="auth-header">
            <h1 class="page-title" id="auth-title">Redefinir senha</h1>
            <p class="text-secondary">Crie uma nova senha para acessar sua conta.</p>
        </header>

        <form method="POST" action="/redefinir-senha" class="auth-form">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <?php require BASE_PATH . '/src/Views/partials/auth/feedback.php'; ?>

            <div class="form-group">
                <label class="form-label" for="password">
                    Nova senha <span class="required" aria-hidden="true">*</span>
                </label>
                <div class="input-icon-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        autocomplete="new-password"
                        minlength="8"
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
                <?php else: ?>
                    <p class="form-hint">Use pelo menos 8 caracteres.</p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">
                    Confirmar nova senha <span class="required" aria-hidden="true">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    autocomplete="new-password"
                    minlength="8"
                    required
                    aria-required="true"
                    <?= isset($errors['password_confirmation']) ? 'aria-invalid="true" aria-describedby="password-confirmation-error"' : '' ?>
                >
                <?php if (isset($errors['password_confirmation'])): ?>
                    <p class="form-error" id="password-confirmation-error">
                        <i class="ph ph-warning-circle" aria-hidden="true"></i>
                        <?= e($errors['password_confirmation']) ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block auth-submit" data-loading>
                    <span class="btn-label">Redefinir senha</span>
                    <span class="spinner spinner-sm" hidden aria-hidden="true"></span>
                </button>
            </div>
        </form>

        <footer class="auth-footer">
            <p class="text-secondary">
                <a href="/login" class="text-brand">Voltar para o login</a>
            </p>
        </footer>
    </div>
</section>
<?php require BASE_PATH . '/src/Views/layouts/public_footer.php'; ?>
