<?php
declare(strict_types=1);

/**
 * Front controller público.
 *
 * Este é o único ponto de entrada da aplicação. Ele NÃO é a view de login:
 * as views ficam em src/Views/pages/auth/ e são renderizadas pelos controllers.
 *
 * Exemplo de fluxo:
 * GET /login -> AuthController::showLogin() -> src/Views/pages/auth/login.php
 *
 * Dependências do projeto destino:
 * - vendor/autoload.php;
 * - src/bootstrap.php (sessão, erros, timezone, helpers e()/csrf_field());
 * - Router do core (App\Core\Router).
 */
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';
require BASE_PATH . '/src/bootstrap.php';

$routes = require BASE_PATH . '/src/Routes/web.php';

// TODO: registrar as rotas no Router do core e despachar a requisição.
//
// $router = new \App\Core\Router();
// foreach ($routes as [$method, $path, $handler, $middlewares]) {
//     $router->add($method, $path, $handler, $middlewares);
// }
// $router->dispatch(
//     $_SERVER['REQUEST_METHOD'] ?? 'GET',
//     parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'
// );
