# AGENTS.md — Regras Globais e Protocolo de Execução Obrigatório

O detalhe vive nas skills (`.agentes/skills/*/SKILL.md`, `.agents/skills/*/SKILL.md` ou `skills/*/SKILL.md`). Este arquivo é o gatekeeper supremo: nunca gere ou altere código sem seguir o protocolo abaixo.

---

## 🛑 PROTOCOLO ZERO (PRE-FLIGHT OBRIGATÓRIO)

Antes de gerar qualquer código, criar ou editar views, controllers, rotas ou componentes:

1. **PARE E IDENTIFIQUE**: Consulte a tabela de roteamento abaixo para saber qual skill rege o pedido.
2. **ACIONE `core-modern-css-first` ANTES DE QUALQUER CRIAÇÃO**: Sempre que for criar algo novo (módulo, tela, componente, formulário, tabela, modal, JS, etc.), carregue e aplique `skills/core-modern-css-first/SKILL.md` **antes** de escrever qualquer código. Aplique as 5 perguntas da seção 18 (HTML5 → CSS → elemento nativo → recurso moderno de CSS → somente então JavaScript).
3. **INFORME A DECISÃO ANTES DE CODIFICAR**: Após aplicar as 5 perguntas, informe ao usuário se a solução será nativa (HTML/CSS) ou em JavaScript, e o porquê. Só prossiga com a criação após o usuário confirmar que faz sentido.
4. **LEIA ANTES DE AGIR**: Chame a ferramenta de leitura do seu ambiente (`read_file`, `skill`, `view_file` ou equivalente) para carregar o `SKILL.md` correspondente na pasta de skills do projeto (`.agentes/skills/`, `.agents/skills/` ou `skills/`). Se tocar em telas/UX, carregue também os arquivos da subpasta `references/`. É **terminantemente proibido** chamar ferramentas de escrita ou cuspir código antes de ler a skill.
5. **PROVA DE LEITURA**: Na sua primeira resposta ao usuário, declare explicitamente antes do código:
   > `📖 [Skill Ativa: <nome>] Requisitos validados: <listar 3 regras da skill que guiarão a solução>`.
6. **EXECUÇÃO**: Escreva o código estritamente dentro das convenções da skill.
7. **GATE DE ENTREGA**: Rode `php bin/lint-ui.php` (ou `php .agentes/skills/core-ui/scripts/lint-ui.php` / `php skills/core-ui/scripts/lint-ui.php`) com **0 erros** antes de considerar a tarefa pronta.

---

## 🗺️ Mapa de Roteamento de Skills

*Caminho base no projeto: `.agentes/skills/` (ou `.agents/skills/` / `skills/`)*

| Intenção do Usuário / Tarefa | Skill Obrigatória | Arquivo a Carregar | Leituras Obrigatórias |
|---|---|---|---|
| Criar sistema, módulo, scaffold full-stack, CRUD, listagem, filtros, badge | `core` | `.agentes/skills/core/SKILL.md` | `core` (árvore unificada) + `core-ui` |
| Markup, HTML, CSS, formulário, tabela, modal, classes, tokens, JS | `core-ui` | `.agentes/skills/core-ui/SKILL.md` | `references/components.md` + `references/ux.md` |
| Reduzir JavaScript desnecessário, priorizar HTML5 nativo e CSS moderno (validação de formulários, modais/dialog, abas, seletores pesquisáveis, tabelas, toasts, animações, container queries e pseudoclasses) | `core-modern-css-first` | `skills/core-modern-css-first/SKILL.md` | `core-modern-css-first` |
| Revisar ou corrigir responsividade, layout mobile, rolagem horizontal e adaptação de telas, tabelas, formulários, modais e barras de navegação para dispositivos pequenos (320px a 768px) sem CSS inline | `core-responsividade` | `skills/core-responsividade/SKILL.md` | `core-responsividade` + `core-modern-css-first` |
| Criar ou reescrever tema escuro, modo dark, corrigir contraste ruim em tela escura, auditar legibilidade de temas escuros | `core-modo-dark` | `skills/core-modo-dark/SKILL.md` | `core-modo-dark` |
| Autenticação, sessão, CSRF, permissões RO/RW, hash, sanitize | `core-security` | `.agentes/skills/core-security/SKILL.md` | `core-security` |
| Otimizar queries SQL, N+1, Web Vitals, lentidão, cache | `core-performance` | `.agentes/skills/core-performance/SKILL.md` | `core-performance` |
| Revisar código contra vulnerabilidades OWASP | `core-security-review` | `.agentes/skills/core-security-review/SKILL.md` | `languages/php.md` |
| Build de assets, pipeline css/js, manifest.json, deploy | `core-build-deploy` | `.agentes/skills/core-build-deploy/SKILL.md` | `core-build-deploy` |
| Integração com API externa, webhook, Focus NFe, fila de e-mail | `core-integrations` | `.agentes/skills/core-integrations/SKILL.md` | `core-integrations` |
| SSO Office 365 / Microsoft Entra ID | `core-auth-office365` | `.agentes/skills/core-auth-office365/SKILL.md` | `core-auth-office365` |
| 2FA por TOTP | `core-auth-totp` | `.agentes/skills/core-auth-totp/SKILL.md` | `core-auth-totp` |
| Configurar `.env`, `.env.example`, variáveis de ambiente | `core-env` | `.agentes/skills/core-env/SKILL.md` | `core-env` |
| Licenciamento e ativação offline (RSA) | `core-licensing` | `.agentes/skills/core-licensing/SKILL.md` | `core-licensing` |
| Módulo de documentação interna `/docs` | `core-documents` | `.agentes/skills/core-documents/SKILL.md` | `core-documents` |

---

## ⚡ As 11 Regras de Ouro (Inalteráveis)

1. **Só use classes do catálogo**: Consulte `core-ui/references/components.md`. Não invente classes CSS.
2. **Zero CSS Inline**: Proibido `style="..."`, `<style>`, HEX fora de `variables.css` e `var(--token)` inexistente.
3. **Filtro só no submit**: Apenas via formulário `method="GET"` ao clicar em **"Filtrar"/"Buscar"** ou teclar `Enter` + botão **"Limpar"**. Proibido requisição com `oninput`/`keyup`/debounce em tabelas e relatórios.
4. **Ícones Phosphor**: Use apenas `ph ph-*`. Proibido emoji como ícone e bibliotecas externas.
5. **Escape e Proteção**: Saída HTML sempre com `<?= e($var) ?>`; escrita sempre com `<?= csrf_field() ?>` ou header `X-CSRF-Token`.
6. **Controle RO/RW**: Perfil `ro` não grava — esconda botões de ação e bloqueie no backend com HTTP `403`.
7. **Quatro Estados de Tela**: Toda tela e componente deve prever: carregando (*loading*), vazio (*empty*), erro (*error*) e desabilitado (*disabled*).
8. **Modo Claro e Escuro**: Todo componente deve funcionar e respeitar contraste (texto 4,5:1; bordas 3:1) em ambos os temas.
9. **Assets**: Edite exclusivamente em `resources/css/` e `resources/js/` e compile com `composer build-assets`. **Nunca edite `public/assets/` diretamente**.
10. **Badge de Novo Módulo**: Módulo novo deve ser registrado em `\App\Core\Modules::RELEASE_DATES` para exibir badge por 15 dias.
11. **Gate de Qualidade**: Rode `php bin/lint-ui.php` (ou `php .agentes/skills/core-ui/scripts/lint-ui.php`) com **0 erros** antes de entregar o código.
