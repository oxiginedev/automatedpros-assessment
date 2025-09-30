<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

final class OrderService
{
    public function createOrder(User $user, Cart $cart): Order
    {
        if (! $cart->items()->count()) {
            throw new BadRequestException(
                'Cart is empty'
            );
        }

        $subtotal = $cart->items->reduce(function (int $carry, CartItem $item) {
            return $carry + ($item->product->price * $item->quantity);
        }, 0);

        $order = $user->orders()->create([
            'subtotal' => $subtotal,
            'status' => OrderStatus::PENDING,
        ]);

        $orderItems = $cart->items->map(function (CartItem $item) use ($order) {
            return [
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
            ];
        });

        OrderItem::fillAndInsert($orderItems);

        return $order;
    }
}
