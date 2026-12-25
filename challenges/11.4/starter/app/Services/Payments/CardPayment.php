<?php

namespace App\Services\Payments;

use App\Contracts\PaymentMethod;

class CardPayment implements PaymentMethod
{
    public function name(): string
    {
        return 'card';
    }

    public function pay(int $totalCents): array
    {
        return ['method' => $this->name(), 'total_cents' => $totalCents, 'status' => 'paid'];
    }
}
