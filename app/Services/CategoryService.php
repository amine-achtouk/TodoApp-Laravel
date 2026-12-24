<?php

namespace App\Services;


use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

class CategoryService
{
    public function getAll(User $user)
    {

        $query = $user->isAdmin() ? Category::query() : $user->categories();

        return $query->latest()->paginate(12);

    }


    public function create(array $data, User $user)
    {
        $data['slug'] = Str::slug($data['name']);

        return $user->categories()->create($data);
    }

    public function update(array $data, Category $category)
    {
        $data['slug'] = Str::slug($data['name']);

        $category->update($data);

        return $category;

    }

    public function delete(Category $category)
    {
        $category->delete();
    }
}