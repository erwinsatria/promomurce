<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['order_id', 'rating_token_id', 'stars', 'review'])]
class Rating extends Model
{
    protected function casts(): array
    {
        return [
            'stars' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function ratingToken(): BelongsTo
    {
        return $this->belongsTo(RatingToken::class);
    }
}
