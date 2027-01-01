<?php

namespace App\Services\Admin;


use App\Models\Category;

class CategoryService
{
    public function getTodos(Category $category, array $filters = [])
    {
        return $category->todos()
            ->with('category')
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['priority'] ?? null, fn ($q, $priority) => $q->where('priority', $priority))
            ->latest()
            ->latest('id')
            ->paginate(12)
            ->withQueryString();
    }
}
