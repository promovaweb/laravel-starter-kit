# Comece com seu agente — Laravel Starter Kit

Guia operacional para agentes de código criarem e evoluírem uma aplicação Laravel nova a partir de `promovaweb/laravel-starter-kit`. O arquivo `AGENTS.md` deste repositório destina-se apenas a quem desenvolve e mantém o próprio starter kit.

## 1. O que é este template e quando usar

- Repositório template: `https://github.com/promovaweb/laravel-starter-kit` (licença MIT).
- Stack: Laravel 13, PHP 8.3 ou superior, Inertia 3, React 19, TypeScript, Tailwind CSS 4 e Vite.
- O que já vem pronto: autenticação com Laravel Fortify, verificação de e-mail, autenticação de dois fatores, passkeys (`@laravel/passkeys`), perfil, tema claro/escuro/sistema, equipes (`User`, `Team`, `Membership`, `TeamInvitation`) com papéis (`owner`, `admin`, `member`), convites com expiração e dashboard em `/{current_team}/dashboard`.
- Quando usar: quando a pessoa quer começar uma aplicação web monolítica Laravel + Inertia + React sem refazer conta, segurança e multi-equipes.
- Quando não usar: quando o projeto é apenas uma API pura sem interface Inertia/React, um pacote instalável via Composer (este repositório é ponto de partida, não dependência) ou quando já existe uma aplicação Laravel em andamento com arquitetura própria de contas e equipes.

## 2. Olhe o ambiente e o projeto antes de codificar

Antes de criar ou alterar arquivos:

1. Confirme as versões locais de PHP (8.3+), Composer 2, Node.js (22+) e npm.
2. Pergunte à pessoa se ela quer iniciar em uma pasta nova (pelo template) ou se já clonou o repositório.
3. Confirme qual banco de dados será usado no ambiente local (SQLite vem pronto por padrão) e qual domínio de negócio entrará na aplicação.
4. Leia `PROJECT.md` e `routes/web.php` para respeitar as rotas e middlewares de equipe existentes (`EnsureTeamMembership` e `SetTeamUrlDefaults`).

## 3. Como criar o projeto e preparar o ambiente

Verifique as ferramentas locais:

```bash
php -v
composer --version
node -v
npm -v
```

Crie o projeto com o Laravel Installer (5.18 ou superior):

```bash
laravel new minha-app --using=https://github.com/promovaweb/laravel-starter-kit
cd minha-app
```

Ou clone o repositório diretamente (ou a partir do repositório criado pelo botão **Use this template** no GitHub):

```bash
git clone https://github.com/promovaweb/laravel-starter-kit minha-app
cd minha-app
```

Prepare dependências, `.env`, chave da aplicação, banco SQLite e build inicial:

```bash
composer setup
```

Suba o ambiente local (servidor PHP, fila, logs com Pail e Vite):

```bash
composer run dev
```

## 4. Credenciais e variáveis de ambiente

O `composer setup` copia `.env.example` para `.env` e executa `php artisan key:generate`.

- `APP_NAME`, `APP_URL` e `APP_KEY`: nome, endereço e chave da aplicação (nunca commite `.env` nem imprima `APP_KEY`).
- `DB_CONNECTION`: vem configurado como `sqlite` por padrão; ajuste `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` se usar PostgreSQL ou MySQL.
- `MAIL_MAILER`, `MAIL_FROM_ADDRESS` e `MAIL_FROM_NAME`: vem como `log` no ambiente local para inspecionar e-mails de verificação e convites de equipe sem enviar mensagens reais.
- `SESSION_DRIVER`, `QUEUE_CONNECTION` e `CACHE_STORE`: configurados como `database` por padrão.
- `AWS_ACCESS_KEY_ID` e `AWS_SECRET_ACCESS_KEY`: opcionais, preenchidos apenas se a aplicação usar disco S3.

## 5. Como encaixar o domínio da pessoa na estrutura

- Mantenha a estrutura padrão do Laravel (`app/Models`, `app/Http/Controllers`, `app/Http/Middleware`, `routes/`, `resources/js/pages`).
- Proteja toda rota pertencente a uma equipe sob o prefixo `{current_team}` com os middlewares `auth`, `verified` e `EnsureTeamMembership::class`.
- Use `SetTeamUrlDefaults` (já configurado) para preencher `{current_team}` nas URLs nomeadas do Laravel.
- Renderize páginas com `Inertia::render(...)` apontando para componentes em `resources/js/pages/`.
- Gere funções TypeScript tipadas de rotas com Laravel Wayfinder importando de `@/actions/` ou `@/routes/`.
- Use os comandos `php artisan make:` com `--no-interaction` para criar models, migrations, controllers, form requests e testes Pest.

```php
<?php

use App\Http\Controllers\ProjectController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function (): void {
        Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    });
```

## 6. Receitas mais comuns no dia a dia

| Tarefa | Comando ou caminho | Observação |
| --- | --- | --- |
| Listar rotas registradas | `php artisan route:list` | Aceita `--method`, `--name` e `--path` |
| Criar model com migration e factory | `php artisan make:model Project -mf --no-interaction` | Cria model, migration e factory prontos para Pest |
| Aplicar migrations | `php artisan migrate` | Nunca rode `migrate:fresh` fora do ambiente local |
| Compilar frontend (Vite) | `npm run build` | Resolve erros de manifesto Vite em testes ou preview |
| Formatar PHP (Pint) | `vendor/bin/pint --dirty --format agent` | Rode sempre após editar arquivos PHP |
| Formatar e conferir frontend | `npm run lint:check`, `npm run format:check`, `npm run types:check` | ESLint, Prettier e `tsc --noEmit` |
| Análise estática PHP | `composer types:check` | Executa PHPStan/Larastan |
| Verificação completa local | `composer ci:check` | Roda lint, formatação, tipos frontend/backend e testes Pest |

## 7. Cuidados e o que nunca fazer

- **Nunca rode `php artisan migrate:fresh --seed` fora do ambiente local**: o comando apaga todos os dados do banco configurado no `.env`.
- **Não quebre o isolamento de equipes**: toda consulta de domínio vinculada a equipe deve filtrar pela equipe atual e validar permissão pelo papel (`owner`, `admin`, `member`).
- **Não exponha segredos**: nunca coloque senhas, chaves ou tokens reais em `.env.example`, fixtures, testes ou logs.
- **Não altere dependências sem pedido**: evite adicionar pacotes Composer ou npm desnecessários sem alinhar com a pessoa.
- **No Inertia v3**: não use `Inertia::lazy()` (use `Inertia::optional()`) nem assuma Axios instalado (o Inertia v3 usa o cliente XHR nativo).

## 8. Como testar com Pest

O projeto usa Pest 5 e PHPUnit 13. Escreva testes de feature para novas rotas, políticas de equipe e regras de negócio usando factories de `database/factories/`.

Crie um teste de feature:

```bash
php artisan make:test --pest ProjectIndexTest --no-interaction
```

Exemplo de teste de feature validando acesso autenticado por equipe:

```php
<?php

use App\Models\User;

test('authenticated user can access team dashboard', function (): void {
    $user = User::factory()->create();
    $team = $user->currentTeam;

    $response = $this->actingAs($user)
        ->get(route('dashboard', ['current_team' => $team]));

    $response->assertOk();
});
```

Execute um teste específico ou a suíte inteira:

```bash
php artisan test --compact --filter=ProjectIndexTest
php artisan test --compact
```

## 9. Servidor MCP e skills para agentes (Laravel Boost e Specsfy)

O template já traz o servidor MCP do Laravel Boost configurado em `.mcp.json`:

```json
{
  "mcpServers": {
    "laravel-boost": {
      "command": "php",
      "args": ["artisan", "boost:mcp"]
    }
  }
}
```

- Use as ferramentas do Laravel Boost (`search-docs`, `database-schema`, `database-query`, `get-absolute-url`, `browser-logs`) quando o MCP estiver ativo no seu cliente.
- As skills versionadas do projeto ficam em `.agents/skills` (gerenciadas por `skills-lock.json`) e podem ser consultadas com `npm run skills:list`.

## 10. Confira antes de entregar

1. `vendor/bin/pint --dirty --format agent` aplicou o padrão PHP sem pendências.
2. `composer ci:check` passou por completo (ESLint, Prettier, `tsc --noEmit`, Pint, PHPStan e testes Pest).
3. Nenhuma credencial ou arquivo `.env` foi adicionado ao controle de versão.
4. Novas rotas ligadas a equipes usam o prefixo `{current_team}` com `EnsureTeamMembership` e têm testes Pest cobrindo acesso autorizado e bloqueado.
5. O build do frontend (`npm run build`) funciona se houve alteração em `resources/`.

## 11. Onde achar o resto

- [Visão geral e instalação (README.md)](https://raw.githubusercontent.com/promovaweb/laravel-starter-kit/main/README.md)
- [Contexto, capacidades e limites do template (PROJECT.md)](https://raw.githubusercontent.com/promovaweb/laravel-starter-kit/main/PROJECT.md)
- [Histórico de mudanças (CHANGELOG.md)](https://raw.githubusercontent.com/promovaweb/laravel-starter-kit/main/CHANGELOG.md)
- [Guia de colaboração por issue (CONTRIBUTING.md)](https://raw.githubusercontent.com/promovaweb/laravel-starter-kit/main/CONTRIBUTING.md)
- [Variáveis de ambiente de exemplo (.env.example)](https://raw.githubusercontent.com/promovaweb/laravel-starter-kit/main/.env.example)
- [Rotas web (routes/web.php)](https://raw.githubusercontent.com/promovaweb/laravel-starter-kit/main/routes/web.php)
- [Documentação da Promovaweb](https://promovaweb.com/docs/)
