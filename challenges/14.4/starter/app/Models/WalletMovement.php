<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletMovement extends Model
{
    protected $fillable = [
        'wallet_id',
        'type',
        'amount',
        'reference_id',
        'stall_name',
        'idempotency_key',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }
}
