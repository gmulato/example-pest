# Pest na prática — exemplo Laravel

Projeto Laravel mínimo (**Lista de Tarefas**) para demonstrar testes com
[Pest](https://pestphp.com): 6 exemplos em 3 níveis (Unidade, Feature, E2E).

## Documentação

1. [Instalando o Pest e plugins](docs/01-instalacao.md) — Pest, plugin Laravel, browser (Playwright).
2. [Executando os testes](docs/02-executando-testes.md) — filtro, suites, grupos, cobertura, paralelo.
3. [O exemplo](docs/03-exemplo.md) — domínio escolhido, organização e o que cada teste garante.

## Começo rápido

```bash
composer install
npm install
npx playwright install chromium   # para os testes E2E
php artisan migrate
./vendor/bin/pest                 # roda tudo
```
