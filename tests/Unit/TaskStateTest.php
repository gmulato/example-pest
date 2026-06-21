<?php

use App\Models\Task;

/*
|--------------------------------------------------------------------------
| TESTE DE UNIDADE #1 — mudança de estado da tarefa
|--------------------------------------------------------------------------
| Sem banco: cria a Task em memória e checa a lógica pura de concluir/reabrir.
| Roda em milissegundos. Mostra expectations encadeadas.
*/

it('marca como concluída e volta para pendente', function () {
    $task = new Task(['title' => 'Estudar Pest']);

    expect($task->markAsCompleted()->completed)->toBeTrue()
        ->and($task->markAsPending()->completed)->toBeFalse();
});

it('permite encadear (fluent) retornando a própria tarefa', function () {
    $task = new Task(['title' => 'Lavar louça']);

    expect($task->markAsCompleted())->toBeInstanceOf(Task::class);
});
