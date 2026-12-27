<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Requests\Index\IndexCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{


    public function __construct(private CategoryService $categoryService) {}



    public function index(IndexCategoryRequest $request)
    {
        return CategoryResource::collection($this->categoryService->getAll($request->user(), $request->validated()));
    }



    public function store(StoreCategoryRequest $storeCategoryRequest)
    {
        $category = $this->categoryService->create($storeCategoryRequest->validated(), $storeCategoryRequest->user());

        return response()->json([
            'Category' => new CategoryResource($category),
            'message'  => 'Category created successfully'], 201);

    }



    public function show(Category $category)
    {
        Gate::authorize('view', $category);
        return new CategoryResource($category);
    }



    public function update(UpdateCategoryRequest $updateCategoryRequest, Category $category)
    {
        Gate::authorize('update', $category);
        $category = $this->categoryService->update($updateCategoryRequest->validated(), $category);

        return response()->json([
            'Category' => new CategoryResource($category),
            'message'  => 'Category updated successfully',
        ], 200);
    }



    public function destroy(Category $category)
    {
        Gate::authorize('delete', $category);
        $this->categoryService->delete($category);

        return response()->json(['message' => 'Category deleted successfully'], 200);
    }
}
