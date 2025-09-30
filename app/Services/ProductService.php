<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class ProductService
{
    public function listProducts(array $filters = [])
    {
        $category = $filters['category'] ?? null;
        $perPage = $filters['per_page'] ?? 20;

        return Product::query()
            ->with(['categories', 'inventory'])
            ->when($category, function (Builder $query) use ($category) {
                $query->whereHas('categories', function (Builder $q) use ($category) {
                    $q->where('name', $category);
                });
            })
            ->orderBy('name')
            ->simplePaginate($perPage);
    }

    public function createProduct(User $user, array $input)
    {
        Gate::forUser($user)->authorize('create', Product::class);

        $product = DB::transaction(function () use ($input) {
            $product = Product::create([
                'name' => $input['name'],
                'description' => $input['description'],
                'price' => $input['price'],
            ]);

            $product->inventory()->create([
                'stock' => $input['stock'],
            ]);

            if (isset($input['categories'])) {
                $product->categories()->sync($input['categories']);
            }

            return $product->with([
                'categories',
                'inventory',
            ]);
        });

        return $product;
    }

    public function deleteProduct(User $user, Product $product)
    {
        Gate::forUser($user)->authorize('delete', $product);

        $product->categories()->detach();

        // Could maybe add a check to prevent deletion, if inventory still exists
        $product->inventory()->delete();
        $product->delete();
    }
}
