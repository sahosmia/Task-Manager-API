<?php

namespace App\Services;

use App\Repositories\Interfaces\TaskRepositoryInterface;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository
    ) {}

    // All Task
    public function getAllTasks(array $filters = [])
    {
        return $this->taskRepository->all($filters);
    }

    // Create task
    public function createTask(array $data)
    {
        $data['user_id'] = auth()->id();

        return $this->taskRepository->store($data);
    }

    // Get single task by id
    public function getTaskById(int $id)
    {
        return $this->taskRepository->find($id);
    }

    // Update task
    public function updateTask(int $id, array $data)
    {
        return $this->taskRepository->update($id, $data);
    }

    // Delete task
    public function deleteTask(int $id)
    {
        return $this->taskRepository->delete($id);
    }

    public function updateTaskStatus(int $id, string $status)
    {
        return $this->taskRepository->update($id, ['status' => $status]);
    }
}
