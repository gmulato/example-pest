<?php

use App\Models\Task;

/*
|--------------------------------------------------------------------------
| TESTE DE INTEGRAÇÃO/FEATURE #2 — concluir tarefa + listagem
|--------------------------------------------------------------------------
| Usa factory (+faker) para montar dados. Toca a rota PATCH e confere
| tanto o banco quanto o que a tela renderiza.
*/

it('alterna o status da tarefa ao concluir', function () {
    $task = Task::factory()->create(); // pendente por padrão

    $this->patch("/tasks/{$task->id}/toggle")->assertRedirect('/tasks');

    expect($task->refresh()->completed)->toBeTrue();
});

it('lista tarefas com seus rótulos de status', function () {
    Task::factory()->create(['title' => 'Tarefa pendente']);
    Task::factory()->completed()->create(['title' => 'Tarefa pronta']);

    $this->get('/tasks')
        ->assertOk()
        ->assertSeeText('Tarefa pendente')
        ->assertSeeText('Tarefa pronta')
        ->assertSeeText('Pendente')
        ->assertSeeText('Concluída');
});
