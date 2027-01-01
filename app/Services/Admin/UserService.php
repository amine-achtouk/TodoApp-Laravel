<?php

namespace App\Services\Admin;

use App\Models\User;

class UserService
{

    public function getAllUser (array $filters = [])
    {
        return User::query()
            ->withCount(['categories', 'todos'])
            ->when($filters['search'] ?? null, fn($q, $search) => $q->where(
                fn ($group) => $group
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
            ))
            ->latest()
            ->latest('id')
            ->paginate(12)
            ->withQueryString();
    }

    public function getOneUser (User $user)
    {
        return $user->load(['categories' => fn ($q) => $q->withCount('todos')])
        ->loadCount(['categories', 'todos']);
    }
}
