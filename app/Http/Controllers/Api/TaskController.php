<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeTaskStatusRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;


class TaskController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected TaskService $taskService
    ) {}

    // index
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['status', 'priority']);
            $tasks = $this->taskService->getAllTasks($filters);

            return $this->successResponse(TaskResource::collection($tasks)->response()->getData(true), 'Tasks retrieved successfully');
        } catch (Exception $e) {
            Log::error('Task Index Error: ' . $e->getMessage());
            return $this->errorResponse('Failed to retrieve tasks.', 500);
        }
    }

    // Store
    public function store(StoreTaskRequest $request): JsonResponse
    {
        try {
            $task = $this->taskService->createTask($request->validated());

            return $this->successResponse(new TaskResource($task), 'Task created successfully', 201);
        } catch (Exception $e) {
            Log::error('Task Store Error: ' . $e->getMessage());
            return $this->errorResponse('Failed to create task.', 500);
        }
    }

    // Show
    public function show(int $id): JsonResponse
    {
        try {
            $task = $this->taskService->getTaskById($id);

            return $this->successResponse(new TaskResource($task), 'Task retrieved successfully');
        } catch (Exception $e) {
            Log::error('Task Show Error: ' . $e->getMessage());
            return $this->errorResponse('Task not found or access denied.', 404);
        }
    }

    // Update
    public function update(UpdateTaskRequest $request, int $id): JsonResponse
    {
        try {
            $task = $this->taskService->updateTask($id, $request->validated());

            return $this->successResponse(new TaskResource($task), 'Task updated successfully');
        } catch (Exception $e) {
            Log::error('Task Update Error: ' . $e->getMessage());
            return $this->errorResponse('Failed to update task.', 500);
        }
    }

    // Remove
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->taskService->deleteTask($id);

            return $this->successResponse("", 'Task deleted successfully');
        } catch (Exception $e) {
            Log::error('Task Destroy Error: ' . $e->getMessage());
            return $this->errorResponse('Failed to delete task.', 500);
        }
    }

    // Change Status
    public function changeStatus(ChangeTaskStatusRequest $request, int $id): JsonResponse
    {
        try {
            $task = $this->taskService->updateTaskStatus($id, $request->validated()['status']);

            return $this->successResponse(new TaskResource($task), 'Task status updated successfully');
        } catch (Exception $e) {
            Log::error('Task Status Update Error: ' . $e->getMessage());
            return $this->errorResponse('Failed to update task status.', 500);
        }
    }
}
