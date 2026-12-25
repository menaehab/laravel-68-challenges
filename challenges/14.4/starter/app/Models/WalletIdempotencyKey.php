<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletIdempotencyKey extends Model
{
    protected $fillable = [
        'key',
        'request_hash',
        'response_status',
        'response_body',
    ];

    protected function casts(): array
    {
        return [
            'response_body' => 'array',
        ];
    }
}
