<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\PurchasedBookFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchasedBook extends Model
{
    /** @use HasFactory<PurchasedBookFactory> */
    use HasFactory;

    /**
     * The attributes that are not mass-assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unlocked_at' => 'datetime',
        ];
    }

    /**
     * Get the user who made the purchase.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the book that was purchased.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
