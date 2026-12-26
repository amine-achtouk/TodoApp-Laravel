<?php

namespace App\Services;

use App\Models\Todo;
use App\Models\User;

class TodoService
{
    public function getAll(User $user)
    {
        $qeury = $user->isAdmin() ? Todo::query() : $user->todos();

        return $qeury->latest()->paginate(12);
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
