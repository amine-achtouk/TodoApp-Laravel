<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Index\IndexTodoRequest;
use App\Http\Requests\Todo\StoreTodoRequest;
use App\Http\Requests\Todo\UpdateTodoRequest;
use App\Http\Resources\TodoResource;
use App\Models\Todo;
use App\Services\TodoService;
use Illuminate\Support\Facades\Gate;

class TodoController extends Controller
{
    public function __construct(private TodoService $todoService) {}


    public function index(IndexTodoRequest $request)
    {
        return TodoResource::collection($this->todoService->getAll($request->user(), $request->validated()));
    }


    public function store(StoreTodoRequest $storeTodoRequest)
    {
        $todo = $this->todoService->create($storeTodoRequest->validated(), $storeTodoRequest->user());

        return response()->json([
            'message' => 'Todo created successfully.',
            'data'    => new TodoResource($todo->load('category')),
        ], 201);
    }


    public function show(Todo $todo)
    {
        Gate::authorize('view', $todo);

        return new TodoResource($todo->load('category'));
    }


    public function update(UpdateTodoRequest $updateTodoRequest, Todo $todo)
    {
        Gate::authorize('update', $todo);

        $todo = $this->todoService->update($updateTodoRequest->validated(), $todo);

        return response()->json([
            'message' => 'Todo updated successfully.',
            'data'    => new TodoResource($todo->load('category')),
        ], 200);
    }


    public function destroy(Todo $todo)
    {
        Gate::authorize('delete', $todo);
        $this->todoService->delete($todo);

        return response()->json([
            'message' => 'Todo deleted successfully.',
        ], 200);
    }
}
