<?php
declare(strict_types=1);

/**
 * Preview temporário das telas de autenticação.
 *
 * Uso:
 *   php -S localhost:8000 -t preview
 *   http://localhost:8000/
 *
 * Este arquivo NÃO substitui public/index.php nem o Router do core.
 * Ele apenas renderiza as views com stubs para inspeção visual.
 */

define('BASE_PATH', dirname(__DIR__));

if (isset($_GET['asset'])) {
    $asset = basename((string) $_GET['asset']);
    $files = match ($asset) {
        'base.css' => [
            BASE_PATH . '/resources/css/core/variables.css',
            __DIR__ . '/assets/base.css',
        ],
        'auth.css' => [BASE_PATH . '/resources/css/modules/auth.css'],
        'app.js' => [__DIR__ . '/assets/app.js'],
        'auth.js' => [__DIR__ . '/assets/auth.js'],
        default => null,
    };

    if ($files === null) {
        http_response_code(404);
        exit('Asset não encontrado.');
    }

    $extension = pathinfo($files[0], PATHINFO_EXTENSION);
    header('Content-Type: ' . ($extension === 'css' ? 'text/css' : 'application/javascript') . '; charset=UTF-8');

    foreach ($files as $file) {
        if (is_file($file)) {
            readfile($file);
            echo "\n";
        }
    }
    exit;
}

require __DIR__ . '/stubs.php';

$page = (string) ($_GET['page'] ?? 'login');
$state = (string) ($_GET['state'] ?? '');
$currentPage = in_array($page, ['login', 'forgot-password', 'reset-password', 'register'], true)
    ? $page
    : 'login';

$theme = $_GET['theme'] ?? $_COOKIE['preview_theme'] ?? 'light';
$theme = in_array($theme, ['light', 'dark'], true) ? $theme : 'light';
$appName = 'Preview';
$errors = [];
$old = [];
$sent = false;
$token = 'token-de-exemplo';

if ($state === 'error') {
    $errors = [
        'name' => 'Informe seu nome completo.',
        'email' => 'Informe um e-mail válido (ex.: nome@empresa.com).',
        'password' => 'A senha deve ter pelo menos 8 caracteres.',
        'password_confirmation' => 'As senhas não conferem.',
        'auth' => 'Não foi possível concluir a operação. Verifique os campos destacados.',
    ];
    $old = [
        'name' => 'Maria Silva',
        'email' => 'maria@',
    ];
}

if ($currentPage === 'forgot-password' && isset($_GET['sent'])) {
    $sent = true;
}

$view = BASE_PATH . '/src/Views/pages/auth/' . $currentPage . '.php';

ob_start();
require $view;
$html = (string) ob_get_clean();

$themeQuery = '&amp;theme=' . e($theme);
$nav = '<nav class="preview-nav" aria-label="Preview de autenticação">'
    . '<span class="preview-note">Preview temporário</span>'
    . '<a href="?page=login' . $themeQuery . '">Login</a>'
    . '<a href="?page=forgot-password' . $themeQuery . '">Recuperar senha</a>'
    . '<a href="?page=reset-password' . $themeQuery . '">Redefinir senha</a>'
    . '<a href="?page=register' . $themeQuery . '">Criar conta</a>'
    . '<a href="?page=' . e($currentPage) . '&amp;state=error' . $themeQuery . '">Estado de erro</a>'
    . '<a href="?page=forgot-password&amp;sent=1' . $themeQuery . '">Recuperação enviada</a>'
    . '<a href="?page=' . e($currentPage) . '&amp;theme=dark">Tema escuro</a>'
    . '<a href="?page=' . e($currentPage) . '&amp;theme=light">Tema claro</a>'
    . '</nav>';

$html = preg_replace('/<main\b/', $nav . '<main', $html, 1) ?? $html;

// Phosphor Icons: no projeto real vem no app.min.css; aqui usamos o CDN só no preview.
$phosphor = '<link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css">';
$html = preg_replace('/<\/head>/', $phosphor . '</head>', $html, 1) ?? $html;

echo $html;
