<?php
/**
 * Partial: alternância de tema claro/escuro.
 *
 * O estado inicial vem de data-theme no <html>; o JS apenas persiste a escolha.
 */
$theme = $theme ?? 'light';
$isDark = $theme === 'dark';
?>
<button
    type="button"
    class="btn btn-sm auth-theme-toggle"
    data-action="toggle-theme"
    aria-label="Alternar entre modo claro e escuro"
    aria-pressed="<?= e($isDark ? 'true' : 'false') ?>"
>
    <i class="ph ph-moon icon-sm<?= e($isDark ? ' hidden' : '') ?>" data-theme-icon="moon" aria-hidden="true"></i>
    <i class="ph ph-sun icon-sm<?= e($isDark ? '' : ' hidden') ?>" data-theme-icon="sun" aria-hidden="true"></i>
    <span data-theme-label><?= e($isDark ? 'Modo claro' : 'Modo escuro') ?></span>
</button>
