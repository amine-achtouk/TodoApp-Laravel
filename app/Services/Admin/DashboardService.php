<?php

namespace App\Services\Admin;

use App\Enums\TodoStatus;
use App\Models\Category;
use App\Models\Todo;
use App\Models\User;

class DashboardService
{
    public function getStats()
    {
       return [
        'users_count'      => User::count(),
        'categories_count' => Category::count(),
        'todos_count'      => Todo::count(),
        'todos_by_status'  => Todo::query()->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status'),
        'overdue_todos'    => Todo::query()
            ->whereDate('due_date', '<', today())
            ->where('status', '!=', TodoStatus::Done)
            ->count(),
       ];
    }
}
