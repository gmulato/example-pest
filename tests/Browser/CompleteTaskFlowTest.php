<?php

use App\Models\Task;

/*
|--------------------------------------------------------------------------
| TESTE E2E/UI #2 — concluir tarefa pelo navegador
|--------------------------------------------------------------------------
| Pré-cria a tarefa com factory, abre a tela, clica em "Concluir" e
| confere que o rótulo virou "Concluída". É o teste de ACEITAÇÃO.
*/

it('conclui uma tarefa pela tela', function () {
    Task::factory()->create(['title' => 'Lavar louça']);

    $page = visit('/tasks');

    $page->assertSee('Lavar louça')
        ->assertSee('Pendente')
        ->press('Concluir')
        ->assertSee('Concluída')
        ->assertNoSmoke();
});
