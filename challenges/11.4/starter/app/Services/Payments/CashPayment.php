<?php

namespace App\Services\Payments;

use App\Contracts\PaymentMethod;

class CashPayment implements PaymentMethod
{
    public function name(): string
    {
        return 'cash';
    }

    public function pay(int $totalCents): array
    {
        return ['method' => $this->name(), 'total_cents' => $totalCents, 'status' => 'paid'];
    }
}
