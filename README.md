# Autenticação — esqueleto reutilizável

Esqueleto completo de autenticação para projetos do ecossistema **GLPI Analytics / Core**:

- Login, recuperação de senha, redefinição e criação de conta.
- Cenário atmosférico animado (dia/noite) e avatar vetorial interativo.
- Estrutura MVC em `src/`, views em `src/Views/`, CSS/JS fonte em `resources/`.
- Validação nativa (HTML5) + CSS moderno; JavaScript apenas para interação.
- Stubs de controller/model com TODOs de segurança para concluir no projeto destino.

> **Escopo:** este pacote entrega a estrutura e a interface. Ele **não** inclui 2FA, OAuth, dashboard, migrations, build script nem lógica real de banco/e-mail. Os controllers e models são stubs comentados.

---

## Índice

1. [Requisitos](#1-requisitos)
2. [Estrutura do pacote](#2-estrutura-do-pacote)
3. [Instalação em 6 passos](#3-instalação-em-6-passos)
4. [Integração detalhada](#4-integração-detalhada)
5. [Banco de dados](#5-banco-de-dados)
6. [Concluir os stubs](#6-concluir-os-stubs)
7. [Segurança obrigatória](#7-segurança-obrigatória)
8. [Personalização](#8-personalização)
9. [Testes](#9-testes)
10. [Checklist de produção](#10-checklist-de-produção)
11. [Solução de problemas](#11-solução-de-problemas)
12. [Preview local](#12-preview-local)

---

## 1. Requisitos

| Item | Obrigatório | Observação |
|---|---|---|
| PHP 8.1+ | Sim | `declare(strict_types=1)`, `match`, tipos union |
| PDO + MySQL/MariaDB | Sim | Prepared statements |
| Core do projeto | Sim | `App\Core\Controller`, `Repository`, `MiddlewareInterface`, `Router` |
| Helpers globais | Sim | `e()`, `csrf_field()`, `csrf_token()`, `session()`, `flash()`, `redirect()`, `sanitize_input()` |
| `SecurityHelper` | Sim | `hashPassword()`, `verifyPassword()`, `generateToken()` |
| `Mailer` | Sim | `Mailer::send($to, $subject, $body, $isHtml = true)` |
| Phosphor Icons | Sim | Já incluído no CSS global do core |
| Pipeline de assets | Sim | `composer build-assets` ou `bin/build-assets.php` |
| `BASE_PATH` definido | Sim | Usado pelos `require` das views |

Se o projeto destino não tiver algum desses itens, **não copie os arquivos ainda**: adapte o esqueleto ou implemente a dependência primeiro.

---

## 2. Estrutura do pacote

```text
moder-login/
├── README.md                          ← este guia
├── SKILL.md                           ← protocolo para o agente
├── public/
│   └── index.php                      ← front controller (stub)
├── src/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── PasswordResetController.php
│   │   └── RegisterController.php
│   ├── Middlewares/
│   │   ├── AuthMiddleware.php
│   │   ├── CsrfMiddleware.php
│   │   └── GuestMiddleware.php
│   ├── Models/
│   │   ├── PasswordResetToken.php
│   │   └── User.php
│   ├── Routes/
│   │   └── web.php
│   └── Views/
│       ├── layouts/
│       │   ├── public_header.php
│       │   └── public_footer.php
│       ├── partials/auth/
│       │   ├── ambient-backdrop.php   ← cenário dia/noite
│       │   ├── avatar.php             ← avatar SVG interativo
│       │   ├── feedback.php
│       │   └── theme-toggle.php
│       └── pages/auth/
│           ├── login.php
│           ├── forgot-password.php
│           ├── reset-password.php
│           └── register.php
├── resources/
│   ├── css/
│   │   ├── core/variables.css         ← tokens (merge no projeto)
│   │   └── modules/auth.css           ← cena + avatar + formulários
│   └── js/
│       └── pages/auth.js              ← tema, senha, loading, avatar
└── preview/                           ← NÃO vai para produção
    ├── index.php
    ├── stubs.php
    └── assets/
```

### Rotas incluídas

| Método | Caminho | Ação | Middlewares |
|---|---|---|---|
| GET | `/login` | `AuthController::showLogin` | `GuestMiddleware` |
| POST | `/login` | `AuthController::login` | `GuestMiddleware`, `CsrfMiddleware` |
| POST | `/logout` | `AuthController::logout` | `AuthMiddleware`, `CsrfMiddleware` |
| GET | `/recuperar-senha` | `PasswordResetController::showRequest` | `GuestMiddleware` |
| POST | `/recuperar-senha` | `PasswordResetController::send` | `GuestMiddleware`, `CsrfMiddleware` |
| GET | `/redefinir-senha/{token}` | `PasswordResetController::showReset` | `GuestMiddleware` |
| POST | `/redefinir-senha` | `PasswordResetController::reset` | `GuestMiddleware`, `CsrfMiddleware` |
| GET | `/criar-conta` | `RegisterController::show` | `GuestMiddleware` |
| POST | `/criar-conta` | `RegisterController::store` | `GuestMiddleware`, `CsrfMiddleware` |

---

## 3. Instalação em 6 passos

### Passo 1 — Copiar os arquivos

Copie para o projeto destino, preservando os caminhos:

```text
src/Controllers/AuthController.php
src/Controllers/PasswordResetController.php
src/Controllers/RegisterController.php
src/Middlewares/AuthMiddleware.php
src/Middlewares/CsrfMiddleware.php
src/Middlewares/GuestMiddleware.php
src/Models/User.php
src/Models/PasswordResetToken.php
src/Routes/web.php
src/Views/layouts/public_header.php
src/Views/layouts/public_footer.php
src/Views/partials/auth/*.php
src/Views/pages/auth/*.php
resources/css/modules/auth.css
resources/js/pages/auth.js
```

**Não copie** `preview/`, `README.md` nem `SKILL.md` para produção.

> Se o projeto usa `views/` na raiz em vez de `src/Views/`, mova as views e atualize os `require BASE_PATH . '/src/Views/...'` nos arquivos. O lint do core só varre `src/Views/`.

### Passo 2 — Fazer o merge dos tokens

O arquivo `resources/css/core/variables.css` do pacote é **mínimo**. Não sobrescreva o do projeto. Copie apenas os blocos novos para o `variables.css` existente:

- Cenário: `--scene-*`, `--sun-*`, `--cloud-*`, `--bird-stroke`, `--moon-*`, `--star-*`, `--firefly-*`, `--shooting-star`.
- Avatar: `--avatar-*`.
- Movimento: `--ease-spring`.

No bloco `[data-theme="dark"]`, adicione apenas:

```css
--avatar-stage: #242A34;
--avatar-stage-star: rgb(255 255 255 / 45%);
--avatar-ring: rgb(72 169 197 / 16%);
```

Se o projeto já tem esses tokens com outros valores, **mantenha os do projeto** e ajuste apenas o que faltar.

### Passo 3 — Registrar as rotas

O arquivo `src/Routes/web.php` retorna um array no formato:

```php
return [
    ['GET', '/login', [AuthController::class, 'showLogin'], [GuestMiddleware::class]],
    // ...
];
```

Registre essas rotas no Router do projeto. Se o projeto já tem `src/Routes/web.php`, **mescle** as entradas — não substitua o arquivo inteiro.

### Passo 4 — Ajustar o front controller

O `public/index.php` do pacote é um stub. Se o projeto já tem um front controller, **não o substitua**. Apenas garanta que:

1. `vendor/autoload.php` é carregado.
2. `src/bootstrap.php` é carregado (sessão, helpers, erros).
3. As rotas de `src/Routes/web.php` são registradas e despachadas.

Exemplo mínimo (adapte à API real do seu Router):

```php
$routes = require BASE_PATH . '/src/Routes/web.php';

$router = new \App\Core\Router();
foreach ($routes as [$method, $path, $handler, $middlewares]) {
    $router->add($method, $path, $handler, $middlewares);
}
$router->dispatch(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'
);
```

### Passo 5 — Registrar os assets

Adicione ao pipeline de build:

```text
resources/css/modules/auth.css
resources/js/pages/auth.js
```

No ponto de entrada do JavaScript, importe e inicialize:

```js
import { initAuthPages } from './pages/auth.js';

initAuthPages();
```

Se o pipeline apenas concatena arquivos (sem módulos ES), remova o `export` e chame `initAuthPages()` no fim do arquivo.

As views já usam `Controller::asset()`:

```php
<link rel="stylesheet" href="<?= \App\Core\Controller::asset('assets/css/app.min.css') ?>">
<link rel="stylesheet" href="<?= \App\Core\Controller::asset('assets/css/modules/auth.min.css') ?>">
<script src="<?= \App\Core\Controller::asset('assets/js/pages/auth.min.js') ?>" defer></script>
```

Ajuste os caminhos se o seu build gera outro nome.

### Passo 6 — Criar as tabelas e concluir os stubs

1. Execute o SQL da seção [Banco de dados](#5-banco-de-dados).
2. Implemente os `TODO` de `AuthController`, `PasswordResetController`, `RegisterController`, `User` e `PasswordResetToken` conforme a seção [Concluir os stubs](#6-concluir-os-stubs).
3. Rode o lint e teste as quatro telas.

---

## 4. Integração detalhada

### 4.1 Views e layout

As views fazem includes explícitos:

```php
require BASE_PATH . '/src/Views/layouts/public_header.php';
// ... conteúdo ...
require BASE_PATH . '/src/Views/layouts/public_footer.php';
```

O `public_header.php` espera:

| Variável | Tipo | Padrão |
|---|---|---|
| `$title` | string | `Acesso ao sistema` |
| `$page` | string | `auth.login` |
| `$theme` | string | `session('theme')` ou `light` |
| `$moduleCss` | string | `modules/auth` |
| `$pageJs` | string | `pages/auth` |
| `$appName` | string | `Sistema` |

**Duas formas de integrar:**

1. **Manter os includes** (como está) e chamar `$this->render('auth/login', $data)` sem layout.
2. **Usar o layout do core**: remova os dois `require` das views e chame `$this->render('auth/login', $data, 'public_header')`, desde que o `render` do projeto inclua o layout automaticamente.

Não faça as duas coisas ao mesmo tempo, ou o cabeçalho/rodapé serão duplicados.

### 4.2 Middlewares

| Middleware | Comportamento |
|---|---|
| `GuestMiddleware` | Se `session('user_id')` existir, redireciona para `/dashboard`. Ajuste o destino. |
| `AuthMiddleware` | Se não houver sessão, flash de erro e redireciona para `/login`. |
| `CsrfMiddleware` | Stub. O Router do core já valida CSRF globalmente; use este middleware apenas se o seu Router não validar. |

Se o Router já aplica CSRF, remova `CsrfMiddleware` das rotas para evitar validação dupla — ou implemente-o de forma idempotente.

### 4.3 Tema claro/escuro

- O servidor renderiza `data-theme` a partir de `session('theme')` (ou `light`).
- O JS lê `localStorage.theme`, aplica e persiste no clique.
- Para eliminar o flash entre render e JS, persista o tema na sessão do servidor:

```php
// TODO no controller de tema (ou no bootstrap)
$_SESSION['theme'] = in_array($_POST['theme'] ?? '', ['light', 'dark'], true)
    ? $_POST['theme']
    : 'light';
```

O botão já atualiza `aria-pressed`, o rótulo e os ícones.

### 4.4 Avatar e cenário

- `ambient-backdrop.php` é decorativo (`aria-hidden="true"`, `pointer-events: none`).
- `avatar.php` é decorativo e reage a foco, senha visível, erro e tema.
- Toda a animação está em `auth.css`, com `prefers-reduced-motion` desligando os movimentos.
- Se quiser remover a cena, apague o `require` de `ambient-backdrop.php` no `public_header.php` e os blocos `.auth-scene-*` do CSS.
- Se quiser remover o avatar, apague o `require` de `avatar.php` nas views e o bloco do avatar no CSS/JS.

---

## 5. Banco de dados

SQL para MySQL 8 / MariaDB 10.2+:

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('ro', 'rw') NOT NULL DEFAULT 'ro',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE password_reset_tokens (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_prt_hash (token_hash),
    KEY idx_prt_user (user_id),
    CONSTRAINT fk_prt_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

Notas:

- `email` com `VARCHAR(190)` funciona bem com índice `utf8mb4`.
- `role` alimenta o controle RO/RW do core (`$_SESSION['role']`).
- O token em texto puro **nunca** é salvo: apenas `hash('sha256', $token)`.
- Se o projeto usa migrations, crie a migration equivalente em vez de rodar o SQL manualmente.

---

## 6. Concluir os stubs

> Adicione os `use` correspondentes no topo dos arquivos (`App\Helpers\SecurityHelper`, `App\Models\User`, `App\Models\PasswordResetToken`, o namespace real do `Mailer`) e use `\PDO` / `\DateTimeImmutable` com barra inicial se não houver `use`.

### 6.1 `User`

```php
public function findByEmail(string $email): ?array
{
    $stmt = $this->db->prepare(
        'SELECT id, name, email, password_hash, role
           FROM users
          WHERE email = :email
          LIMIT 1'
    );
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(\PDO::FETCH_ASSOC);

    return $user ?: null;
}

public function emailExists(string $email): bool
{
    $stmt = $this->db->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);

    return (bool) $stmt->fetchColumn();
}

public function create(array $data): int
{
    $stmt = $this->db->prepare(
        'INSERT INTO users (name, email, password_hash, role, created_at)
         VALUES (:name, :email, :hash, :role, NOW())'
    );
    $stmt->execute([
        'name'  => $data['name'],
        'email' => $data['email'],
        'hash'  => $data['password_hash'],
        'role'  => $data['role'] ?? 'ro',
    ]);

    return (int) $this->db->lastInsertId();
}

public function updatePassword(int $userId, string $passwordHash): void
{
    $stmt = $this->db->prepare(
        'UPDATE users SET password_hash = :hash, updated_at = NOW() WHERE id = :id'
    );
    $stmt->execute(['hash' => $passwordHash, 'id' => $userId]);
}
```

> Ajuste `$this->db` para o acesso PDO exposto pelo `App\Core\Repository` do seu projeto.

### 6.2 `PasswordResetToken`

```php
public function createForUser(int $userId, string $tokenHash, string $expiresAt): void
{
    $this->db->beginTransaction();

    $delete = $this->db->prepare('DELETE FROM password_reset_tokens WHERE user_id = :user_id');
    $delete->execute(['user_id' => $userId]);

    $insert = $this->db->prepare(
        'INSERT INTO password_reset_tokens (user_id, token_hash, expires_at, created_at)
         VALUES (:user_id, :hash, :expires_at, NOW())'
    );
    $insert->execute([
        'user_id'    => $userId,
        'hash'       => $tokenHash,
        'expires_at' => $expiresAt,
    ]);

    $this->db->commit();
}

public function findValid(string $tokenHash): ?array
{
    $stmt = $this->db->prepare(
        'SELECT id, user_id, expires_at
           FROM password_reset_tokens
          WHERE token_hash = :hash
            AND used_at IS NULL
            AND expires_at > NOW()
          LIMIT 1'
    );
    $stmt->execute(['hash' => $tokenHash]);
    $row = $stmt->fetch(\PDO::FETCH_ASSOC);

    return $row ?: null;
}

public function consume(int $id): void
{
    $stmt = $this->db->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

public function deleteForUser(int $userId): void
{
    $stmt = $this->db->prepare('DELETE FROM password_reset_tokens WHERE user_id = :user_id');
    $stmt->execute(['user_id' => $userId]);
}
```

### 6.3 `AuthController::login`

```php
public function login(): void
{
    $email = trim((string) sanitize_input($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $this->render('auth/login', [
            'title'  => 'Acesso ao sistema',
            'page'   => 'auth.login',
            'errors' => ['auth' => 'E-mail ou senha inválidos.'],
            'old'    => ['email' => $email],
        ]);
        return;
    }

    // TODO: aplicar rate limit (reuse o do core, se existir).

    $users = new User();
    $user = $users->findByEmail($email);

    if ($user === null || !SecurityHelper::verifyPassword($password, $user['password_hash'])) {
        flash('error', 'E-mail ou senha inválidos.');
        redirect('/login');
        return;
    }

    if (password_needs_rehash($user['password_hash'], PASSWORD_ARGON2ID, [
        'memory_cost' => 65536,
        'time_cost'   => 4,
        'threads'     => 1,
    ])) {
        $users->updatePassword((int) $user['id'], SecurityHelper::hashPassword($password));
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['role'] = $user['role'] ?? 'ro';

    flash('status', 'Bem-vindo(a)!');
    redirect('/dashboard');
}
```

### 6.4 `AuthController::logout`

```php
public function logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
    redirect('/login');
}
```

### 6.5 `PasswordResetController::send`

Resposta **sempre genérica** para não revelar se o e-mail existe.

```php
public function send(): void
{
    $email = trim((string) sanitize_input($_POST['email'] ?? ''));
    $user = (new User())->findByEmail($email);

    if ($user !== null) {
        $token = SecurityHelper::generateToken(32);
        $tokenHash = hash('sha256', $token);
        $expiresAt = (new \DateTimeImmutable('+1 hour'))->format('Y-m-d H:i:s');

        (new PasswordResetToken())->createForUser((int) $user['id'], $tokenHash, $expiresAt);

        // Ajuste para o helper real do projeto (ex.: get_env_var('APP_URL')).
        $baseUrl = rtrim((string) get_env_var('APP_URL'), '/');
        $link = $baseUrl . '/redefinir-senha/' . rawurlencode($token);

        Mailer::send(
            $email,
            'Redefinir senha',
            '<p>Recebemos um pedido para redefinir sua senha.</p>'
            . '<p><a href="' . e($link) . '">Criar nova senha</a></p>'
            . '<p>O link expira em 1 hora. Se não foi você, ignore este e-mail.</p>',
            true
        );
    }

    $this->render('auth/forgot-password', [
        'title'  => 'Recuperar senha',
        'page'   => 'auth.forgot-password',
        'errors' => [],
        'old'    => ['email' => $email],
        'sent'   => true,
    ]);
}
```

> `get_env_var()` existe em `src/Helpers/globals.php` no core. Se o projeto usa outra função, adapte. Nunca monte o link com host vindo do `Host` header.

### 6.6 `PasswordResetController::reset`

```php
public function reset(): void
{
    $token = trim((string) ($_POST['token'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');

    $tokens = new PasswordResetToken();
    $record = $token !== '' ? $tokens->findValid(hash('sha256', $token)) : null;

    if ($record === null) {
        flash('error', 'Link inválido ou expirado. Solicite um novo.');
        redirect('/recuperar-senha');
        return;
    }

    $errors = [];
    if (strlen($password) < 8) {
        $errors['password'] = 'A senha deve ter pelo menos 8 caracteres.';
    }
    if ($password !== $confirmation) {
        $errors['password_confirmation'] = 'As senhas não conferem.';
    }

    if ($errors !== []) {
        $this->render('auth/reset-password', [
            'title'  => 'Redefinir senha',
            'page'   => 'auth.reset-password',
            'token'  => $token,
            'errors' => $errors,
        ]);
        return;
    }

    (new User())->updatePassword(
        (int) $record['user_id'],
        SecurityHelper::hashPassword($password)
    );

    $tokens->consume((int) $record['id']);
    $tokens->deleteForUser((int) $record['user_id']);

    flash('status', 'Senha redefinida. Faça login novamente.');
    redirect('/login');
}
```

### 6.7 `RegisterController::store`

```php
public function store(): void
{
    $name = trim((string) sanitize_input($_POST['name'] ?? ''));
    $email = trim((string) sanitize_input($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['password_confirmation'] ?? '');

    $errors = [];

    if ($name === '' || mb_strlen($name) > 120) {
        $errors['name'] = 'Informe um nome com até 120 caracteres.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Informe um e-mail válido.';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'A senha deve ter pelo menos 8 caracteres.';
    }
    if ($password !== $confirmation) {
        $errors['password_confirmation'] = 'As senhas não conferem.';
    }

    $users = new User();
    if ($errors === [] && $users->emailExists($email)) {
        $errors['email'] = 'Este e-mail já está cadastrado.';
    }

    if ($errors !== []) {
        $this->render('auth/register', [
            'title'  => 'Criar conta',
            'page'   => 'auth.register',
            'errors' => $errors,
            'old'    => ['name' => $name, 'email' => $email],
        ]);
        return;
    }

    $users->create([
        'name'          => $name,
        'email'         => $email,
        'password_hash' => SecurityHelper::hashPassword($password),
        'role'          => 'ro',
    ]);

    flash('status', 'Conta criada. Faça login para continuar.');
    redirect('/login');
}
```

> Ajuste o `role` padrão conforme a regra do projeto. Se o cadastro público não for permitido, remova as rotas `/criar-conta` e o link do login.

---

## 7. Segurança obrigatória

- **Senhas:** apenas `SecurityHelper::hashPassword()` / `verifyPassword()` (Argon2id: 65536 KB, 4, 1). Nunca `md5`, `sha1` ou `PASSWORD_DEFAULT`.
- **Sessão:** `session_regenerate_id(true)` após login; cookies `HttpOnly`, `SameSite=Lax`, expiração de 2h.
- **CSRF:** `<?= csrf_field() ?>` em todos os formulários POST; o Router valida globalmente.
- **XSS:** `<?= e($var) ?>` em toda saída; nenhum `style`/`script` inline.
- **SQL:** 100% prepared statements; `ORDER BY`/`LIMIT` com allowlist.
- **Reset:** token de 32 bytes, salvo apenas como SHA-256, expiração de 1h, uso único, resposta genérica.
- **Rate limit:** aplique no login e no envio de recuperação (reuse o rate limiter do core, se existir).
- **Enumeração:** login e recuperação não devem revelar se o e-mail existe.
- **Logs:** nunca registre senha, token ou hash. Erros vão para `storage/logs/error.log`.
- **Produção:** `display_errors=0`, HTTPS, `.env` fora do Git e do document root.

---

## 8. Personalização

| O que mudar | Onde |
|---|---|
| Textos e títulos | `src/Views/pages/auth/*.php` |
| Nome do sistema | `$appName` no controller ou no bootstrap |
| Cores e tema | tokens em `resources/css/core/variables.css` |
| Tamanho/estilo do card | `.auth-card` em `resources/css/modules/auth.css` |
| Avatar | `src/Views/partials/auth/avatar.php` + bloco `.avatar-*` no CSS + `initAvatar()` no JS |
| Cenário | `src/Views/partials/auth/ambient-backdrop.php` + bloco `.auth-scene-*` |
| Destino após login | `AuthController::login()` e `GuestMiddleware` (`/dashboard`) |
| Expiração do reset | `PasswordResetController::send()` (`+1 hour`) |
| Remover cadastro público | rotas `/criar-conta`, link no login, `RegisterController` |

### Desativar animações

O CSS já respeita `prefers-reduced-motion`. Para desligar globalmente, remova o bloco de `@keyframes`/`animation` ou adicione ao CSS do projeto:

```css
[data-module="auth"] .auth-backdrop { display: none; }
```

---

## 9. Testes

### 9.1 Estáticos

```bash
find src -name '*.php' -print0 | xargs -0 -n1 php -l
node --check resources/js/pages/auth.js   # se o arquivo for ESM, use um .mjs temporário
php bin/lint-ui.php
```

O lint deve terminar com **0 erros**.

### 9.2 Renderização

```bash
php -S 127.0.0.1:8000 -t public
```

Abra:

```text
http://127.0.0.1:8000/login
http://127.0.0.1:8000/recuperar-senha
http://127.0.0.1:8000/redefinir-senha/SEU_TOKEN
http://127.0.0.1:8000/criar-conta
```

### 9.3 Checklist manual

- [ ] `/login` renderiza cena, avatar, card e links.
- [ ] Submit vazio dispara a validação nativa.
- [ ] Olho da senha mostra/oculta e o avatar espia.
- [ ] Focar o e-mail move olhos/cabeça.
- [ ] Focar a senha cobre os olhos.
- [ ] Tema alterna e persiste ao recarregar.
- [ ] Tema escuro mostra pijama, touca e avatar sonolento.
- [ ] `/recuperar-senha` mostra o estado "Link enviado".
- [ ] `/redefinir-senha/{token}` envia o token oculto.
- [ ] `/criar-conta` valida nome, e-mail, senha e confirmação.
- [ ] Erro do servidor mostra avatar alerta + borda vermelha.
- [ ] 320px, 768px e 1024px sem rolagem horizontal.
- [ ] Navegação por Tab com foco visível.
- [ ] Contraste AA nos dois temas.

---

## 10. Checklist de produção

- [ ] Rotas registradas e testadas (GET e POST).
- [ ] `GuestMiddleware`/`AuthMiddleware` aplicados corretamente.
- [ ] CSRF ativo no Router (e sem validação dupla).
- [ ] Tabelas `users` e `password_reset_tokens` criadas.
- [ ] TODOs dos controllers/models concluídos.
- [ ] `Mailer` configurado e link de reset apontando para a URL pública.
- [ ] Rate limit no login e na recuperação.
- [ ] `session_regenerate_id(true)` no login.
- [ ] Cookies `HttpOnly` + `SameSite=Lax` + expiração de 2h.
- [ ] `composer build-assets` executado.
- [ ] `php bin/lint-ui.php` com 0 erros.
- [ ] `preview/` removido do deploy.
- [ ] Nenhum segredo no repositório.
- [ ] Testado em claro/escuro e 320px/768px/1024px.

---

## 11. Solução de problemas

| Sintoma | Causa provável | Solução |
|---|---|---|
| `Call to undefined function e()` | `src/bootstrap.php`/helpers não carregados | Carregue o bootstrap antes das views |
| `Class "App\Core\Controller" not found` | Autoload desatualizado | `composer dump-autoload` |
| 404 em `/login` | Rota não registrada ou front controller não despacha | Registre `src/Routes/web.php` e confira o `dispatch` |
| 419/403 no POST | CSRF ausente ou middleware duplicado | Inclua `csrf_field()` e revise o Router |
| CSS 404 | Build não rodou ou caminho errado | `composer build-assets` e confira `Controller::asset()` |
| Ícones como quadrados | Phosphor CSS não carregado | Inclua o CSS do Phosphor no bundle global |
| Avatar parado | `initAuthPages()` não chamado | Importe/inicialize `resources/js/pages/auth.js` |
| Tema volta ao recarregar | `localStorage` bloqueado ou sessão não persiste | Persista `$_SESSION['theme']` no servidor |
| Link de reset 404 | Rota com `{token}` não registrada | Confira `/redefinir-senha/{token}` |
| Login sempre inválido | Hash não é Argon2id ou e-mail não normalizado | Use `SecurityHelper` e `trim`/`mb_strtolower` no e-mail |
| Reset diz inválido | Token expirado, já usado ou hash diferente | Gere com `generateToken(32)` e salve `hash('sha256', $token)` |

---

## 12. Preview local

O diretório `preview/` é um harness **temporário** para inspecionar as telas sem o core completo:

```bash
php -S 127.0.0.1:8123 -t preview
```

```text
http://127.0.0.1:8123/
```

Ele simula `e()`, `csrf_field()`, `session()`, `Controller::asset()` e os componentes CSS. **Não testa** autenticação real, banco ou e-mail.

Nunca copie `preview/` para produção. O front controller real é `public/index.php`.

---

## Créditos e escopo

Este pacote foi extraído do protótipo `tela_de_login_com_avatar_interativo.html` e reorganizado para o padrão do core. A cena e o avatar são decorativos; a autenticação real é responsabilidade do projeto destino.
