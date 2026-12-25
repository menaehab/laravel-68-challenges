<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealRenewal extends Model
{
    protected $fillable = [
        'meal_subscription_id',
        'amount_cents',
        'delivery_date',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(MealSubscription::class, 'meal_subscription_id');
    }
}
