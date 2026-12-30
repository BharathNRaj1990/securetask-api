<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $taskService
    ) {}

    public function index(Request $request)
    {
        $tasks = $this->taskService->getTasks(
            $request->user()
        );

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'status' => true,
            'message' => 'Task created successfully',
            'data' => new TaskResource($task),
        ], 201);
    }

    public function show(Request $request, int $id)
    {
        $task = $this->taskService->getTask(
            $request->user(),
            $id
        );

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found',
            ], 404);
        }

        return new TaskResource($task);
    }

    public function update(
        UpdateTaskRequest $request,
        int $id
    ) {
        $task = $this->taskService->getTask(
            $request->user(),
            $id
        );

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found',
            ], 404);
        }

        $task = $this->taskService->updateTask(
            $task,
            $request->validated()
        );

        return response()->json([
            'status' => true,
            'message' => 'Task updated successfully',
            'data' => new TaskResource($task),
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $task = $this->taskService->getTask(
            $request->user(),
            $id
        );

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found',
            ], 404);
        }

        $this->taskService->deleteTask($task);

        return response()->json([
            'status' => true,
            'message' => 'Task deleted successfully',
        ]);
    }
}