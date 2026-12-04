<?php
declare(strict_types=1);

/**
 * Stubs exclusivos do preview temporário.
 * Não fazem parte do core e não devem ser copiados para produção.
 */

namespace {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    function csrf_token(): string
    {
        return 'preview-csrf-token';
    }

    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }

    function session(string $key, mixed $default = null): mixed
    {
        return match ($key) {
            'theme' => $_COOKIE['preview_theme'] ?? 'light',
            'status' => null,
            'user_id' => null,
            default => $default,
        };
    }

    function flash(string $type, string $message): void
    {
        // Preview: sem persistência de flash.
    }

    function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}

namespace App\Core {
    final class Controller
    {
        public static function asset(string $path): string
        {
            return match ($path) {
                'assets/css/app.min.css' => 'index.php?asset=base.css',
                'assets/css/modules/auth.min.css' => 'index.php?asset=auth.css',
                'assets/js/app.min.js' => 'index.php?asset=app.js',
                'assets/js/pages/auth.min.js' => 'index.php?asset=auth.js',
                default => '#',
            };
        }
    }
}
