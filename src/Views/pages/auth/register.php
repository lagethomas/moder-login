<?php
/**
 * Página: criação de conta.
 *
 * Validação de formato no HTML5 e validação de negócio no controller
 * (e-mail único, confirmação de senha e hash Argon2id).
 */
$title = 'Criar conta';
$page = 'auth.register';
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
            <h1 class="page-title" id="auth-title">Criar conta</h1>
            <p class="text-secondary">Preencha os dados para começar a usar o sistema.</p>
        </header>

        <form method="POST" action="/criar-conta" class="auth-form">
            <?= csrf_field() ?>
            <?php require BASE_PATH . '/src/Views/partials/auth/feedback.php'; ?>

            <div class="form-group">
                <label class="form-label" for="name">
                    Nome completo <span class="required" aria-hidden="true">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="<?= e($old['name'] ?? '') ?>"
                    autocomplete="name"
                    maxlength="120"
                    required
                    aria-required="true"
                    <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>
                >
                <?php if (isset($errors['name'])): ?>
                    <p class="form-error" id="name-error">
                        <i class="ph ph-warning-circle" aria-hidden="true"></i>
                        <?= e($errors['name']) ?>
                    </p>
                <?php endif; ?>
            </div>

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
                <label class="form-label" for="password">
                    Senha <span class="required" aria-hidden="true">*</span>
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
                    Confirmar senha <span class="required" aria-hidden="true">*</span>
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
                    <span class="btn-label">Criar minha conta</span>
                    <span class="spinner spinner-sm" hidden aria-hidden="true"></span>
                </button>
            </div>
        </form>

        <footer class="auth-footer">
            <p class="text-secondary">
                Já possui uma conta?
                <a href="/login" class="text-brand">Entrar</a>
            </p>
        </footer>
    </div>
</section>
<?php require BASE_PATH . '/src/Views/layouts/public_footer.php'; ?>
