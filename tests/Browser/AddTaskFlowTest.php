<?php

/*
|--------------------------------------------------------------------------
| TESTE E2E/UI #1 — adicionar tarefa pelo navegador (Playwright)
|--------------------------------------------------------------------------
| Navegador de verdade: digita no campo, clica no botão, vê a tarefa na
| lista. assertNoSmoke() garante que não houve erro de JS/console.
*/

it('adiciona uma tarefa pela tela', function () {
    $page = visit('/tasks');

    $page->assertSee('Minhas Tarefas')
        ->fill('title', 'Estudar Pest')
        ->press('Adicionar')
        ->assertSee('Estudar Pest')
        ->assertSee('Pendente')
        ->assertNoSmoke();
});
