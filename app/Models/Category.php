<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Category extends Model
{
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, ProductHasCategory::class);
    }
}
