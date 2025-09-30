<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

final class Cart extends Pivot
{
    protected $table = 'carts';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function hasProductWithId(int $id): bool
    {
        return $this->items->contains(function (CartItem $item) use ($id) {
            return $item->product_id === $id;
        });
    }
}
