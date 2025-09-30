<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

final class CategoryService
{
    public function createCategory(User $user, array $input): Category
    {
        Gate::forUser($user)->authorize('create', Category::class);

        return Category::create([
            'name' => $input['name'],
            'description' => $input['description'],
        ]);
    }

    public function listCategories(array $filters = [])
    {
        $perPage = isset($filters['per_page']) ? $filters['per_page'] : 20;

        return Category::query()
            ->orderBy('name')
            ->simplePaginate($perPage);
    }

    public function updateCategory(User $user, Category $category, array $input): Category
    {
        Gate::forUser($user)->authorize('update', $category);

        $category->update([
            'name' => $input['name'],
            'description' => $input['description'],
        ]);

        $category->refresh();

        return $category;
    }

    public function deleteCategory(User $user, Category $category): void
    {
        Gate::forUser($user)->authorize('delete', $category);

        $category->products()->detach();
        $category->delete();
    }
}
