# 1. Instalando o Pest num projeto Laravel

## Pest + plugin do Laravel

```bash
composer require pestphp/pest --dev --with-all-dependencies
composer require pestphp/pest-plugin-laravel --dev
php artisan pest:install
```

`pest:install` cria o `tests/Pest.php` (configuração central) e ajusta o
`phpunit.xml`.

## Plugin de browser (testes E2E/UI)

O Pest 4 roda testes em navegador real via Playwright.

```bash
composer require pestphp/pest-plugin-browser --dev
npm install playwright @playwright/test --save-dev
npx playwright install chromium
```

> `npx playwright install chromium` baixa o navegador (~uma vez por máquina).
> Sem ele os testes em `tests/Browser` não rodam.

## Estrutura esperada

```
tests/
├── Pest.php          # configuração: TestCase, RefreshDatabase, grupos
├── Unit/             # lógica pura (sem banco)
├── Feature/          # rota + banco
└── Browser/          # navegador real (Playwright)
phpunit.xml           # registra as suites Unit / Feature / Browser
```

No `phpunit.xml`, registre a suite de browser junto das outras:

```xml
<testsuite name="Browser">
    <directory>tests/Browser</directory>
</testsuite>
```

## Verificar

```bash
./vendor/bin/pest
```

Próximo: [executando os testes](02-executando-testes.md).
