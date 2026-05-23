<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasUuids;

    /**
     * The attributes that are not mass-assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Get the cart that contains this item.
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Get the book associated with this cart item.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
