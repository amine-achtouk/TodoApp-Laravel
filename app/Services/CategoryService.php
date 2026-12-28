<?php

namespace App\Services;


use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

class CategoryService
{

    private function generateSlug(string $name) {
        return Str::slug($name) . '-' . Str::lower(Str::random(5));
    }


    public function getAll(User $user, array $filters = [])
    {

        $query = $user->isAdmin() ? Category::query() : $user->categories();

        return $query
        ->when($filters['search'] ?? null,
            fn ($q, $search) => $q->where('name', 'like', "%{$search}%"))
        ->latest()->latest('id')->paginate(12)->withQueryString();

    }


    public function create(array $data, User $user)
    {
        $data['slug'] = $this->generateSlug($data['name']);

        return $user->categories()->create($data);
    }

    public function update(array $data, Category $category)
    {
        if (isset($data['name'])) {
            $data['slug'] = $this->generateSlug($data['name']);
        }

        $category->update($data);

        return $category;

    }

    public function delete(Category $category)
    {
        $category->delete();
    }
}