<?php

namespace App\Services;

use App\Contracts\PaymentGateway;

class StripePaymentGateway implements PaymentGateway
{
    public function charge(int $amountCents, string $currency = 'USD'): array
    {
        return [
            'provider' => 'stripe',
            'amount_cents' => $amountCents,
            'currency' => $currency,
            'status' => 'charged',
        ];
    }
}
