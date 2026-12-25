<?php

namespace App\Services\Payments;

use App\Contracts\PaymentMethod;

class WalletPayment implements PaymentMethod
{
    public function name(): string
    {
        return 'wallet';
    }

    public function pay(int $totalCents): array
    {
        return ['method' => $this->name(), 'total_cents' => $totalCents, 'status' => 'paid'];
    }
}
