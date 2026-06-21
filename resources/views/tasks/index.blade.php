@extends('layouts.app')

@section('title', 'Minhas Tarefas')

@section('content')
    <h1>Minhas Tarefas</h1>

    <form method="POST" action="/tasks">
        @csrf
        <input type="text" name="title" placeholder="Nova tarefa">
        <button type="submit">Adicionar</button>
    </form>

    <ul>
        @foreach ($tasks as $task)
            <li data-testid="task-{{ $task->id }}">
                {{ $task->title }} — <span>{{ $task->statusLabel() }}</span>

                <form method="POST" action="/tasks/{{ $task->id }}/toggle" style="display:inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit">{{ $task->completed ? 'Reabrir' : 'Concluir' }}</button>
                </form>

                <form method="POST" action="/tasks/{{ $task->id }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Remover</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection
