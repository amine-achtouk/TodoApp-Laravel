<?php

namespace App\Services;

use App\Models\Todo;
use App\Models\User;

class TodoService
{
    public function getAll(User $user, array $filters = [])
    {
        $query = $user->isAdmin() ? Todo::query() : $user->todos();

        return $query
            ->with('category')
            ->when($filters['status'] ?? null,
                fn ($q, $status) => $q->where('status', $status))
            ->when($filters['priority'] ?? null,
                fn ($q, $priority) => $q->where('priority', $priority))
            ->when($filters['search'] ?? null,
                fn ($q, $search) => $q->where(
                fn ($group) => $group
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")))
            ->latest()
            ->latest('id')
            ->paginate(12)
            ->withQueryString();
    }

    public function create(array $data, User $user)
    {
        return $user->todos()->create($data);
    }

    public function update(array $data, Todo $todo)
    {
        $todo->update($data);
        return $todo;
    }

    public function delete(Todo $todo)
    {
        $todo->delete();
    }
}
