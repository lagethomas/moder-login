<?php
/**
 * Partial: feedback global do formulário.
 *
 * Espera $errors (array) e, opcionalmente, $authStatus.
 * Erros de campo continuam inline em cada form-group.
 */
$errors = $errors ?? [];
$authStatus = $authStatus ?? session('status');
$authError = $authError ?? ($errors['auth'] ?? null);
?>
<?php if ($authError !== null): ?>
    <div class="form-error auth-feedback" role="alert">
        <i class="ph ph-warning-circle" aria-hidden="true"></i>
        <span><?= e($authError) ?></span>
    </div>
<?php elseif ($authStatus !== null): ?>
    <div class="auth-feedback auth-feedback-success" role="status">
        <i class="ph ph-check-circle" aria-hidden="true"></i>
        <span><?= e($authStatus) ?></span>
    </div>
<?php endif; ?>
