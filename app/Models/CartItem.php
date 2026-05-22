<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    /**
     * The attributes that are not mass-assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Get the user who owns this cart item.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the book associated with this cart item.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
