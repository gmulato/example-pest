# 3. O exemplo: Lista de Tarefas

App mínimo, sem login: criar tarefa, listar, concluir/reabrir, remover.
Um único contexto cobre os 3 níveis da pirâmide de testes.

```
        /\        E2E/UI   (2)  ← Playwright, navegador real
       /  \
      /----\      Feature  (2)  ← rota + banco
     /      \
    /--------\    Unidade  (2)  ← lógica pura, sem banco
```

## Organização

```
app/
├── Models/Task.php                    # title, completed + markAsCompleted/statusLabel
└── Http/Controllers/TaskController.php # index, store, toggle, destroy
database/
├── migrations/..._create_tasks_table.php
└── factories/TaskFactory.php          # faker + estado completed()
resources/views/tasks/index.blade.php   # tela usada nos testes E2E
tests/
├── Unit/      TaskStateTest, TaskStatusLabelTest
├── Feature/   CreateTaskTest, ToggleTaskTest
└── Browser/   AddTaskFlowTest, CompleteTaskFlowTest
```

## O que cada teste garante

### Unidade (sem banco)
| Teste | Garante |
|-------|---------|
| `TaskStateTest` | `markAsCompleted()` / `markAsPending()` mudam o estado e são encadeáveis |
| `TaskStatusLabelTest` | `statusLabel()` retorna "Pendente"/"Concluída" (dataset cobre os 2 casos) |

### Integração/Feature (rota + banco)
| Teste | Garante |
|-------|---------|
| `CreateTaskTest` | `POST /tasks` grava no banco e redireciona; título é obrigatório |
| `ToggleTaskTest` | `PATCH .../toggle` conclui a tarefa; a listagem mostra os rótulos certos |

### E2E/UI (navegador real)
| Teste | Garante |
|-------|---------|
| `AddTaskFlowTest` | usuário digita e clica "Adicionar" → tarefa aparece na tela |
| `CompleteTaskFlowTest` | usuário clica "Concluir" → rótulo vira "Concluída" |

## Onde o Laravel brilha (factory + faker)

Montar cenário de teste em uma linha, com dados realistas:

```php
Task::factory()->create(['title' => 'Lavar louça']); // faker preenche o resto
Task::factory()->completed()->create();              // estado nomeado e legível
Task::factory()->count(5)->create();                 // vários de uma vez
```

`RefreshDatabase` (em `tests/Pest.php`) recria o schema a cada teste →
isolamento total. Banco de teste é `sqlite :memory:` (ver `phpunit.xml`).
