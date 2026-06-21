# 2. Executando os testes

Binário do Pest: `./vendor/bin/pest` (ou `composer test`).

## Rodar tudo (regressão)

```bash
./vendor/bin/pest
```

## Por suite

```bash
./vendor/bin/pest --testsuite=Unit       # só lógica pura (rápido)
./vendor/bin/pest --testsuite=Feature    # só rota + banco
./vendor/bin/pest --testsuite=Browser    # só navegador (Playwright)
```

## Por grupo

Grupos são marcados em `tests/Pest.php` (ex: `acceptance` nos testes de browser).

```bash
./vendor/bin/pest --group=acceptance     # fluxos de aceitação (E2E)
```

## Por nome / filtro

```bash
./vendor/bin/pest --filter="conclui"             # testes que casam com o texto
./vendor/bin/pest tests/Unit/TaskStateTest.php   # um arquivo só
```

## Ver o navegador rodando (E2E headed)

Por padrão os testes de browser rodam **headless** (sem janela). Pra ver o
Chromium na tela durante a apresentação, use `--headed`:

```bash
./vendor/bin/pest --testsuite=Browser --headed             # toda a suite E2E
./vendor/bin/pest --filter="conclui uma tarefa" --headed   # só um teste
```

Flags relacionadas do plugin browser:

| Flag | Faz |
|------|-----|
| `--headed` | abre o Chromium visível |
| `--debug` | logs detalhados nas assertions |
| `--diff` | diff visual em assertions de screenshot |
| `--dark` / `--light` | força o color scheme |

> ⚠️ `--headed` **não** funciona junto com `--parallel`.
> Precisa de ambiente gráfico (não roda em CI/SSH headless).
> O fluxo é rápido — pra inspecionar um passo, salve um print com
> `->screenshot()` dentro do teste.

## Cobertura

```bash
./vendor/bin/pest --coverage             # relatório no terminal
./vendor/bin/pest --coverage --min=80    # falha se cobertura < 80%
```

> Precisa do Xdebug ou PCOV instalado.

## Outros úteis

```bash
./vendor/bin/pest --parallel    # roda em paralelo (mais rápido)
./vendor/bin/pest --bail        # para no primeiro erro
./vendor/bin/pest --dirty       # só os arquivos alterados no git
./vendor/bin/pest --watch       # re-roda ao salvar (TDD)
```

## Atalhos (composer scripts)

Já configurados no `composer.json`:

```bash
composer test:unit
composer test:feature
composer test:e2e
composer test:e2e:headed   # navegador visível
composer test:acceptance
composer test:regression
composer test:parallel
composer test:coverage
```

## Formas de rodar na prática

| Quando | Comando | Por quê |
|--------|---------|---------|
| No dev (TDD) | `pest --testsuite=Unit --watch` | feedback em ms |
| Antes de commitar | `pest --dirty` | só o que mudou |
| No CI / pré-merge | `pest` (regressão) | tudo |
| Validar fluxo do usuário | `pest --group=acceptance` | E2E no navegador |

Próximo: [o exemplo](03-exemplo.md).
