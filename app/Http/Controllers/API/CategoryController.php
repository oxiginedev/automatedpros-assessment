<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

final class CategoryController
{
    public function __construct(
        private CategoryService $categoryService
    ) {}

    public function index(Request $request)
    {
        $categories = $this->categoryService->listCategories();

        return CategoryResource::collection($categories);
    }

    public function store(Request $request): CategoryResource
    {
        $input = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['required', 'string'],
        ]);

        $category = $this->categoryService->createCategory(
            $request->user(),
            $input
        );

        return new CategoryResource($category);
    }

    public function show(Request $request, Category $category): CategoryResource
    {
        Gate::forUser($request->user())->authorize('view', $category);

        return CategoryResource::make($category);
    }

    public function update(Request $request, Category $category): CategoryResource
    {
        $input = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'description' => ['required', 'string'],
        ]);

        $category = $this->categoryService->updateCategory(
            $request->user(),
            $category,
            $input
        );

        return CategoryResource::make($category);
    }

    public function destroy(Request $request, Category $category): Response
    {
        $this->categoryService->deleteCategory($request->user(), $category);

        return response()->noContent();
    }
}
