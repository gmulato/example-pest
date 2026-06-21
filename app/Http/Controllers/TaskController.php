<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::query()->latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        Task::create($data);

        return redirect('/tasks');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $task->completed ? $task->markAsPending() : $task->markAsCompleted();
        $task->save();

        return redirect('/tasks');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect('/tasks');
    }
}
