<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\Request;

final class OrderController
{
    public function __construct(
        private OrderService $orderService
    ) {}

    public function store(Request $request)
    {
        $order = $this->orderService->createOrder(
            $request->user(),
            $request->user()->cart,
        );

        return new OrderResource($order);
    }
}
