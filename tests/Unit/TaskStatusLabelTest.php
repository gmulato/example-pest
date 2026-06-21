<?php

use App\Models\Task;

/*
|--------------------------------------------------------------------------
| TESTE DE UNIDADE #2 — rótulo de status
|--------------------------------------------------------------------------
| describe() agrupa; dataset cobre os dois estados em um único teste.
*/

describe('rótulo de status', function () {
    it('reflete o estado da tarefa', function (bool $completed, string $rotulo) {
        $task = new Task(['title' => 'Tarefa', 'completed' => $completed]);

        expect($task->statusLabel())->toBe($rotulo);
    })->with([
        'pendente' => [false, 'Pendente'],
        'concluída' => [true, 'Concluída'],
    ]);
});
