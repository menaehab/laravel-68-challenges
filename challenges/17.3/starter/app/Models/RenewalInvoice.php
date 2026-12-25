<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenewalInvoice extends Model
{
    protected $fillable = [
        'subscription_id',
        'amount_cents',
        'period_end',
    ];

    protected function casts(): array
    {
        return [
            'period_end' => 'datetime',
        ];
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}
