<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'completed'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['completed' => 'boolean'];
    }

    public function markAsCompleted(): static
    {
        $this->completed = true;

        return $this;
    }

    public function markAsPending(): static
    {
        $this->completed = false;

        return $this;
    }

    /** Rótulo legível do status. */
    public function statusLabel(): string
    {
        return $this->completed ? 'Concluída' : 'Pendente';
    }
}
