<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

final class ProductController
{
    public function __construct(
        private ProductService $productService,
    ) {}

    public function index(Request $request)
    {
        $perPage = $request->query('per_page', '20');
        $category = $request->query('category');

        $products = $this->productService->listProducts([
            'per_page' => $perPage,
            'category' => $category,
        ]);

        return ProductResource::collection($products);
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'categories' => ['sometimes', 'array', 'min:1'],
            'categories.*' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
        ]);

        $product = $this->productService->createProduct($request->user(), $input);

        return new ProductResource($product);
    }

    public function destroy(Request $request, Product $product)
    {
        $this->productService->deleteProduct($request->user(), $product);

        return response()->noContent();
    }
}
