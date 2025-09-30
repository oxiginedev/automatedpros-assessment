<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

final class CartService
{
    public function addToCart(User $user, array $input): Cart
    {
        $cart = Cart::query()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        Gate::forUser($user)->authorize('update', $cart);

        $product = Product::find($input['product_id']);

        if ($product->inventory->stock < $input['quantity']) {
            throw ValidationException::withMessages([
                'quantity' => [__('Existing stock is lower than quantity added')],
            ]);
        }

        $cart = DB::transaction(function () use ($product, $cart, $input): Cart {
            $product->inventory->decrement('stock', $input['quantity']);

            CartItem::updateOrCreate([
                'cart_id' => $cart->id,
                'product_id' => $input['product_id'],
            ], [
                'product_id' => $input['product_id'],
                'quantity' => $input['quantity'],
            ]);

            return $cart;
        });

        return $cart;
    }

    public function fetchCart(User $user): Cart
    {
        return Cart::query()
            ->with('items')
            ->firstWhere('user_id', $user->id);
    }
}
