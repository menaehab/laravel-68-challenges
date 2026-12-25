<?php

namespace App\Services;

use Illuminate\Support\Str;

class PaymentGateway
{
    public function charge(int $userId, int $amount, string $currency): string
    {
        return 'txn_'.Str::lower(Str::random(16));
    }
}
