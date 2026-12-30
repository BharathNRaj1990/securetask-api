<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    public function getTasks(User $user): LengthAwarePaginator
    {
        return $user->tasks()
            ->latest()
            ->paginate(10);
    }

    public function createTask(User $user, array $data): Task
    {
        return $user->tasks()->create($data);
    }

    public function getTask(User $user, int $id): ?Task
    {
        return $user->tasks()->find($id);
    }

    public function updateTask(
        Task $task,
        array $data
    ): Task {
        $task->update($data);

        return $task->refresh();
    }

    public function deleteTask(Task $task): bool
    {
        return $task->delete();
    }
}