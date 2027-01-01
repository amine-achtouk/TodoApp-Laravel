<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IndexCategoryTodoRequest;
use App\Http\Resources\TodoResource;
use App\Models\Category;
use App\Services\Admin\CategoryService;

class CategoryController extends Controller
{
    public function __construct( private CategoryService $category_service) {}

    public function todos(IndexCategoryTodoRequest $index, Category $category)
    {
        return TodoResource::collection(
            $this->category_service->getTodos($category, $index->validated())
        );
    }
}
