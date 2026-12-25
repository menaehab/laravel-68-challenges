<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan_name',
        'amount_cents',
        'status',
        'renews_at',
        'last_renewed_at',
    ];

    protected function casts(): array
    {
        return [
            'renews_at' => 'datetime',
            'last_renewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(RenewalInvoice::class);
    }
}
