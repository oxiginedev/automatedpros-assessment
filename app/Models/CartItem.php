<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

final class CartItem extends Pivot
{
    protected $table = 'cart_items';

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }
}
