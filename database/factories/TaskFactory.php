<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            // faker gera títulos variados sem precisar inventar dados na mão
            'title' => fake()->sentence(3),
            'completed' => false,
        ];
    }

    /** Estado nomeado: tarefa já concluída. */
    public function completed(): static
    {
        return $this->state(fn () => ['completed' => true]);
    }
}
