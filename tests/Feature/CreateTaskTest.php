<?php

use App\Models\Task;

/*
|--------------------------------------------------------------------------
| TESTE DE INTEGRAÇÃO/FEATURE #1 — criar tarefa via POST /tasks
|--------------------------------------------------------------------------
| Integra rota + validação + banco. RefreshDatabase isola cada teste.
| assertDatabaseHas confere o efeito colateral real no banco.
*/

it('cria uma tarefa e redireciona para a lista', function () {
    $response = $this->post('/tasks', ['title' => 'Comprar pão']);

    $response->assertRedirect('/tasks');

    $this->assertDatabaseHas('tasks', [
        'title' => 'Comprar pão',
        'completed' => false,
    ]);
});

it('exige um título', function () {
    $response = $this->post('/tasks', ['title' => '']);

    $response->assertSessionHasErrors('title');

    expect(Task::count())->toBe(0);
});
