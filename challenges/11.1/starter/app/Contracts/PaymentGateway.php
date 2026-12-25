<?php

namespace App\Contracts;

interface PaymentGateway
{
    /**
     * @return array{provider: string, amount_cents: int, currency: string, status: string}
     */
    public function charge(int $amountCents, string $currency = 'USD'): array;
}
