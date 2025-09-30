<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\Http\Resources\CartResource;
use App\Services\CartService;
use Illuminate\Http\Request;

final class CartController
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function store(Request $request): CartResource
    {
        $input = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->cartService->addToCart($request->user(), $input);

        return CartResource::make($cart);
    }

    public function show(Request $request): CartResource
    {
        $cart = $this->cartService->fetchCart($request->user());

        return CartResource::make($cart);
    }
}
