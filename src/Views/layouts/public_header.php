<?php
/**
 * Layout público — abertura do documento.
 *
 * Variáveis esperadas:
 * - $title     (string) título da página;
 * - $page      (string) identificador data-page;
 * - $theme     (string, opcional) 'light' ou 'dark';
 * - $moduleCss (string, opcional) CSS do módulo;
 * - $pageJs    (string, opcional) JS da página.
 */
$theme = $theme ?? session('theme') ?? 'light';
$moduleCss = $moduleCss ?? 'modules/auth';
$pageJs = $pageJs ?? 'pages/auth';
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="<?= e($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'Acesso ao sistema') ?> — <?= e($appName ?? 'Sistema') ?></title>
    <link rel="stylesheet" href="<?= \App\Core\Controller::asset('assets/css/app.min.css') ?>">
    <link rel="stylesheet" href="<?= \App\Core\Controller::asset('assets/css/' . e($moduleCss) . '.min.css') ?>">
</head>
<body data-module="auth" data-page="<?= e($page ?? 'auth.login') ?>">
    <a class="auth-skip-link" href="#auth-main">Ir para o conteúdo</a>
    <?php require BASE_PATH . '/src/Views/partials/auth/ambient-backdrop.php'; ?>
    <main id="auth-main" class="auth-page">
