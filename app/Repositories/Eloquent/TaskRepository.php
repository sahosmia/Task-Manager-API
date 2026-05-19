<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Models\Task;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskRepository implements TaskRepositoryInterface
{
    // all
    public function all(array $filters = []): LengthAwarePaginator
    {
        return Task::query()
            ->with('user')
            ->where('user_id', auth()->id())
            ->when(
                $filters['status'] ?? null,
                function ($query, $status) {
                    $query->where('status', $status);
                }
            )
            ->when(
                $filters['priority'] ?? null,
                function ($query, $priority) {
                    $query->where('priority', $priority);
                }
            )
            ->latest()
            ->paginate(10);
    }

    // Store
    public function store(array $data): Task
    {
        $task = Task::create($data);
        return $task->load('user');
    }

    // Find
    public function find(int $id): Task
    {
        return Task::query()
            ->with('user')
            ->where('user_id', auth()->id())
            ->findOrFail($id);
    }

    // Update
    public function update(int $id, array $data): Task
    {
        $task = $this->find($id);

        $task->update($data);

        return $task->fresh()->load('user');
    }

    // Delete
    public function delete(int $id): bool
    {
        $task = $this->find($id);

        return (bool) $task->delete();
    }
}
