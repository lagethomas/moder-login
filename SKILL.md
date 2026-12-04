---
name: auth-skeleton
description: Use ao implementar o esqueleto de autenticação (login, recuperação, redefinição e cadastro) com cenário animado e avatar interativo em um projeto do ecossistema. Orienta inspeção do core, cópia seletiva, merge de tokens, rotas, build, banco e conclusão dos stubs com CSRF, Argon2id e sessão segura.
---

# SKILL — Implementar o esqueleto de autenticação

> **Como usar:** este arquivo é o protocolo do agente. O passo a passo detalhado, com trechos de código, está no `README.md` do pacote. Para o agente descobrir esta skill automaticamente, copie este arquivo para `.agents/skills/auth-skeleton/SKILL.md` no projeto destino.

---

## 1. Quando usar

Use esta skill quando o pedido for:

- implementar/portar as telas de login, recuperação, redefinição ou cadastro;
- aplicar o cenário animado e o avatar interativo em um projeto;
- reaproveitar este esqueleto em outro sistema do ecossistema.

**Não use** para adicionar 2FA, OAuth/Office 365, dashboard, painel administrativo ou qualquer módulo extra. Esses fluxos têm skills próprias (`core-auth-totp`, `core-auth-office365`).

---

## 2. Pré-flight obrigatório (antes de escrever código)

1. Leia `AGENTS.md` e as skills `core`, `core-ui`, `core-modern-css-first`, `core-security`, `core-modo-dark`, `core-responsividade`, `core-build-deploy` e `core-env`.
2. Inspecione o projeto destino:
   - `composer.json` (autoload, scripts);
   - `src/bootstrap.php` (sessão, helpers, erros);
   - `src/Routes/web.php` (formato das rotas);
   - `src/Views/` ou `views/` (convenção real de views);
   - `src/Views/layouts/` (nomes dos layouts);
   - `bin/build-assets.php` e `public/assets/manifest.json`;
   - `src/Models/User.php`, `src/Controllers/AuthController.php` e telas de login existentes;
   - tabelas `users` e `password_reset_tokens` (ou equivalentes).
3. Confirme o contrato do core:

```text
App\Core\Controller          render(), asset()
App\Core\Repository          acesso PDO / prepared statements
App\Core\MiddlewareInterface handle()
App\Core\Router              add(), dispatch()
Helpers                      e(), csrf_field(), csrf_token(), session(),
                             flash(), redirect(), sanitize_input(), BASE_PATH
App\Helpers\SecurityHelper   hashPassword(), verifyPassword(), generateToken()
Mailer                       send($to, $subject, $body, $isHtml = true)
```

4. Se algo do contrato não existir, **pare e informe o usuário**. Não invente classes, helpers ou assinaturas.
5. Aplique as 5 perguntas de `core-modern-css-first` e **declare a decisão** antes de codificar:
   - HTML5 resolve? (validação, tipos de input)
   - CSS resolve? (estados, tema, animação)
   - Elemento nativo resolve? (`dialog`, `details`, etc.)
   - Recurso moderno de CSS resolve? (`:user-invalid`, `color-mix`, container queries)
   - Só então JavaScript.

---

## 3. Inventário do pacote

| Arquivo | Papel |
|---|---|
| `src/Controllers/AuthController.php` | Login, logout |
| `src/Controllers/PasswordResetController.php` | Solicitar e redefinir senha |
| `src/Controllers/RegisterController.php` | Criar conta |
| `src/Middlewares/AuthMiddleware.php` | Bloqueia visitante em rota privada |
| `src/Middlewares/GuestMiddleware.php` | Mantém autenticado fora do login |
| `src/Middlewares/CsrfMiddleware.php` | Stub (o Router já valida CSRF) |
| `src/Models/User.php` | Consultas de usuário (stub) |
| `src/Models/PasswordResetToken.php` | Tokens de reset (stub) |
| `src/Routes/web.php` | Mapa de rotas |
| `src/Views/layouts/public_header.php` / `public_footer.php` | Shell público |
| `src/Views/partials/auth/ambient-backdrop.php` | Cena dia/noite |
| `src/Views/partials/auth/avatar.php` | Avatar SVG interativo |
| `src/Views/partials/auth/feedback.php` | Feedback global |
| `src/Views/partials/auth/theme-toggle.php` | Alternância de tema |
| `src/Views/pages/auth/*.php` | Quatro telas |
| `resources/css/core/variables.css` | Tokens (merge, não sobrescrever) |
| `resources/css/modules/auth.css` | Cena + avatar + formulários |
| `resources/js/pages/auth.js` | Tema, senha, loading, avatar |
| `preview/` | Harness local — nunca vai para produção |

---

## 4. Protocolo de implementação

Execute na ordem. Não pule etapas.

### Etapa 1 — Integrar sem duplicar

- Se o projeto **já tem** login/autenticação, preserve o backend existente e porte apenas a UI (views, CSS, JS, avatar). Não crie um segundo fluxo.
- Se **não tem**, copie os arquivos listados no inventário, exceto `preview/`, `README.md` e `SKILL.md`.
- Nunca substitua `src/Routes/web.php`, `variables.css`, `public/index.php` ou `bin/build-assets.php` inteiros. Faça merge.

### Etapa 2 — Ajustar caminhos e layout

- Se o projeto usa `views/` na raiz, mova as views e atualize os `require BASE_PATH . '/src/Views/...'`.
- Escolha **uma** forma de layout:
  - manter os includes explícitos (`public_header.php`/`public_footer.php`) e chamar `render()` sem layout; ou
  - remover os includes e usar o layout do core (`render('auth/login', $data, 'public_header')`).
- Nunca use as duas ao mesmo tempo.

### Etapa 3 — Rotas e middlewares

- Mescle as 9 rotas no Router do projeto.
- Ajuste o destino do `GuestMiddleware` (`/dashboard`) para a rota real.
- Se o Router já valida CSRF globalmente, remova `CsrfMiddleware` das rotas para não validar duas vezes.
- Garanta que o front controller carrega `vendor/autoload.php` e `src/bootstrap.php` antes de despachar.

### Etapa 4 — Tokens e assets

- Faça merge apenas dos tokens novos no `variables.css` do projeto; mantenha os valores existentes.
- Registre `resources/css/modules/auth.css` e `resources/js/pages/auth.js` no pipeline.
- Importe e chame `initAuthPages()` no entrypoint JS.
- Rode `composer build-assets`.
- Use `Controller::asset()` nas views; nunca edite `public/assets/`.

### Etapa 5 — Banco de dados

- Crie `users` e `password_reset_tokens` (SQL no README) ou a migration equivalente.
- `users.role` deve existir para o controle RO/RW (`$_SESSION['role']`).
- O token de reset é salvo **apenas** como `hash('sha256', $token)`.

### Etapa 6 — Concluir os stubs

Implemente os `TODO` seguindo o README:

- `User::findByEmail`, `emailExists`, `create`, `updatePassword`;
- `PasswordResetToken::createForUser`, `findValid`, `consume`, `deleteForUser`;
- `AuthController::login` (Argon2id + `session_regenerate_id(true)` + `role`);
- `AuthController::logout` (limpar sessão e cookie);
- `PasswordResetController::send` (resposta genérica + token + e-mail);
- `PasswordResetController::reset` (validar token, confirmar senha, consumir);
- `RegisterController::store` (validar, e-mail único, Argon2id).

### Etapa 7 — Validar

```bash
find src -name '*.php' -print0 | xargs -0 -n1 php -l
php bin/lint-ui.php
composer build-assets
```

O lint deve terminar com **0 erros**. Depois teste as rotas no navegador e em 320px/768px/1024px, claro e escuro.

---

## 5. Regras invioláveis

1. **Não adicione features fora do escopo** (2FA, OAuth, dashboard, admin).
2. **Não use CSS/JS inline** (`style=""`, `<style>`, `onclick`, `oninput`, `onkeyup`).
3. **Não use HEX fora de `variables.css`**; use `var(--token)`.
4. **Não use `!important`**; resolva a especificidade.
5. **Não use emojis como ícone**; use `ph ph-*`.
6. **Não use classes fora do catálogo** (`core-ui/references/components.md`) sem escopo de módulo.
7. **Escape toda saída** com `<?= e($var) ?>`.
8. **Todo POST tem** `<?= csrf_field() ?>`.
9. **SQL 100% prepared statements**; sem interpolação de input.
10. **Senhas só com** `SecurityHelper::hashPassword()` / `verifyPassword()`.
11. **Sessão regenerada** após login; cookies `HttpOnly` + `SameSite=Lax`.
12. **Reset genérico**: não revele se o e-mail existe.
13. **Token de reset**: 32 bytes, hash SHA-256, expiração, uso único.
14. **Rate limit** no login e na recuperação.
15. **Não commite** `.env`, tokens ou credenciais.
16. **Não copie** `preview/` para produção.

---

## 6. Adaptações por projeto

| Situação | Ação |
|---|---|
| Views em `views/` (raiz) | Mover e ajustar os `require`; o lint do core só varre `src/Views/` |
| Layout `header.php`/`footer.php` | Renomear os includes ou usar o parâmetro de layout do `render()` |
| Router com outra API | Adaptar o registro em `src/Routes/web.php`; não alterar o formato do array |
| Login já existe | Portar só a UI e o avatar; manter o backend atual |
| Sem cadastro público | Remover rotas `/criar-conta`, link no login e `RegisterController` |
| Sem Mailer | Implementar o envio antes de concluir `PasswordResetController::send` |
| Sem `APP_URL` | Usar a URL base configurada no projeto; nunca o header `Host` |
| Tema já persistido no servidor | Remover a leitura de `localStorage` ou sincronizá-la com a sessão |
| Projeto usa `views/` e lint próprio | Rodar o lint do projeto além do lint do core |

---

## 7. Testes obrigatórios

### Estáticos

```bash
php -l <arquivo>                     # todos os PHP alterados
php bin/lint-ui.php                  # 0 erros
node --check <auth.js>               # se ESM, validar como .mjs
```

### Funcionais

- [ ] `GET /login` renderiza cena, avatar, card e links.
- [ ] `POST /login` com credenciais válidas cria sessão e redireciona.
- [ ] `POST /login` inválido mostra erro genérico (sem revelar e-mail).
- [ ] `POST /logout` destrói a sessão e volta ao login.
- [ ] `GET/POST /recuperar-senha` responde igual para e-mail existente e inexistente.
- [ ] `GET /redefinir-senha/{token}` valida o token.
- [ ] `POST /redefinir-senha` troca a senha e invalida o token.
- [ ] `GET/POST /criar-conta` valida nome, e-mail único, senha e confirmação.
- [ ] CSRF ausente em POST retorna 419/403.
- [ ] Rota privada sem sessão redireciona para `/login`.
- [ ] Avatar reage a foco no e-mail, foco na senha, espiar e erro.
- [ ] Tema alterna e persiste.
- [ ] 320px/768px/1024px sem rolagem horizontal.
- [ ] Contraste AA nos dois temas.

---

## 8. Definition of Done

- [ ] Rotas registradas e testadas (GET e POST).
- [ ] Middlewares corretos (`Guest`/`Auth`; CSRF sem duplicação).
- [ ] Tabelas criadas (ou migration).
- [ ] TODOs de controllers/models concluídos.
- [ ] `Mailer` e link de reset funcionando.
- [ ] Argon2id, sessão regenerada, cookies seguros.
- [ ] Rate limit no login e na recuperação.
- [ ] Tokens e assets registrados no build.
- [ ] `composer build-assets` executado.
- [ ] `php bin/lint-ui.php` com 0 erros.
- [ ] `preview/` fora do deploy.
- [ ] Relatório final com arquivos alterados, comandos executados e resultados.

---

## 9. Anti-padrões (não faça)

- Copiar `preview/` para o servidor.
- Sobrescrever o `variables.css` do projeto.
- Duplicar rotas de login já existentes.
- Usar `password_hash(..., PASSWORD_DEFAULT)`.
- Salvar o token de reset em texto puro.
- Retornar “e-mail não encontrado” na recuperação.
- Validar CSRF duas vezes (Router + middleware).
- Usar `onclick`/`oninput`/`onkeyup` inline.
- Editar `public/assets/**` manualmente.
- Colocar HEX ou `!important` no `auth.css`.
- Usar `Host` header para montar o link de reset.
- Deixar o avatar sem `aria-hidden="true"`.
- Ignorar `prefers-reduced-motion`.

---

## 10. Troubleshooting

| Sintoma | Causa | Correção |
|---|---|---|
| `e()` indefinido | bootstrap não carregado | Carregar `src/bootstrap.php` |
| `App\Core\Controller` não encontrado | autoload | `composer dump-autoload` |
| 404 nas rotas | rotas não registradas | Mesclar `src/Routes/web.php` e despachar |
| 419/403 no POST | CSRF | Incluir `csrf_field()`; revisar middleware |
| CSS 404 | build | `composer build-assets`; conferir `Controller::asset()` |
| Ícones vazios | Phosphor | Incluir o CSS do Phosphor no bundle |
| Avatar parado | JS não inicializado | Importar/chamar `initAuthPages()` |
| Tema não persiste | `localStorage`/sessão | Persistir `$_SESSION['theme']` |
| Reset inválido | token expirado/usado/hash errado | `generateToken(32)` + `hash('sha256', ...)` |
| Login sempre inválido | hash/e-mail | `SecurityHelper` + normalizar e-mail |

---

## 11. Relatório final ao usuário

Entregue:

1. Lista de arquivos copiados/alterados.
2. Rotas registradas.
3. Tabelas/migrations criadas.
4. TODOs concluídos e o que ficou pendente (se algo do core faltar).
5. Comandos executados e resultado do lint.
6. Como testar (URLs e checklist rápido).

Seja explícito sobre o que é real e o que continua stub. Não afirme que o login funciona se o backend não foi concluído.
