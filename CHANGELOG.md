# Changelog

Todas as mudanças relevantes do Laravel Starter Kit são registradas neste
arquivo. O projeto usa versionamento semântico e publica GitHub Releases a
partir das entradas versionadas abaixo.

## [Não lançado]

## [0.2.6] - 2027-01-01

<!-- resumo -->
- Novo guia pronto para o seu agente de IA criar e evoluir uma aplicação Laravel a partir do template sem erro.
- Blocos de copiar e colar direto no README para iniciar o projeto e usar o servidor MCP Laravel Boost, com validação automática por testes Pest.
<!-- /resumo -->

### Adicionado

- **Guia "Comece com seu agente" (`COMECE-COM-AGENTE.md`, `README.md` e `tests/Feature/AgentGuideTest.php`)**: guia passo a passo na raiz para agentes criarem e evoluírem aplicações a partir do template, seção `## Comece com seu agente` no `README.md` com blocos prontos (aplicação e MCP Laravel Boost) e teste Pest que valida o guia, seus blocos PHP/JSON e os links do repositório.

## [0.2.5] - 2027-01-01

<!-- resumo -->
- Colaboração simplificada por issue no Laravel Starter Kit, com texto pronto para o seu agente de IA abrir erros, ideias ou melhorias.
<!-- /resumo -->

### Alterado

- Adicionada a seção `## Colabore` no `README.md`, o guia para abrir issues com agente no `CONTRIBUTING.md` e os modelos de issue `erro.yml`, `ideia.yml` e `melhoria.yml`, removendo pedidos de pull request.

## [0.2.4] - 2026-12-31

- O README ganha a seção "Apoio", com as empresas que apoiam a Promovaweb:
  StayCloud e Orkesio.

## [0.2.3] - 2026-12-05

- `CLAUDE.md` e `AGENTS.md` passam a ter o mesmo conteúdo, salvo o bloco `specsfy:framework`, em que o Claude importa `@.specsfy/Spec.md`; o `CLAUDE.md` ganha a tabela de status do ClickUp que só existia no `AGENTS.md`, com a seção "Paridade entre agentes", que explica como manter os dois iguais depois de `boost:install` ou `boost:update`.
- Plugin do Antigravity em `.agents/plugins/laravel-boost/` com o MCP `laravel-boost` (`php artisan boost:mcp`), espelho do `.mcp.json` e do `.codex/config.toml`.
- Skills do Laravel Boost com uma pasta real e links relativos em `.claude/skills/` e `.agents/skills/`, no lugar das cópias duplicadas.

## [0.2.2] - 2026-11-22

- Atualiza a identidade visual do projeto e sua apresentação no README.

## [0.2.1] - 2026-11-22

- Documenta a atualização das tarefas do ClickUp para pronto após o commit e publicado após o push.

## [Não lançado]

## [0.2.0] - 2026-11-13

### Adicionado

- Adiciona o arquivo `LICENSE` com a licença MIT, a mesma do starter oficial
  do Laravel de que o projeto deriva, e declara o campo `license` no
  `package.json`.

### Documentação

- Inclui o badge de licença no `README.md` e explica a licença nas seções
  Licença do `README.md` e do `CONTRIBUTING.md`.

## [0.1.2] - 2026-11-13

### Documentação

- Cria o `README.md` para quem usa o template, com o cabeçalho da
  Promovaweb, o Discord, a documentação, os planos e os repositórios usados.
- Cria o `CONTRIBUTING.md` para quem contribui, com o ambiente, as regras do
  código, os comandos de validação e o fluxo de release.
- Adiciona o `.markdownlint.json` com os elementos HTML do cabeçalho.
- Restaura a seção `## [Não lançado]` exigida pelo workflow `Release`.

## [0.1.1] - 2026-08-21

### Adicionado

- Publica o sistema de identidade visual e as referências de marca do starter
  kit.

## [0.1.0] - 2026-07-29

### Funcionalidades

- Publica o template Laravel 13 com Inertia 3, React 19, autenticação,
  passkeys e equipes.
- Gerencia as skills do projeto por meio do `skills-lock.json` e dos comandos
  `skills:list`, `skills:restore` e `skills:update`.
- Instala o framework e as skills do Specsfy pelo repositório público da
  Promovaweb.

### Operação

- Valida o changelog em cada atualização da `main`.
- Publica tags e GitHub Releases por tag semântica ou execução manual do
  workflow `Release`.
