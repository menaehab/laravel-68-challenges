<?php

namespace App\Services\Payments;

use App\Contracts\PaymentMethod;
use InvalidArgumentException;

class PaymentMethodFactory
{
    public function make(string $method): PaymentMethod
    {
        // TODO: Resolve 'cash', 'card', or 'wallet' into its PaymentMethod implementation,
        // and throw InvalidArgumentException for unknown names.
        throw new InvalidArgumentException("Unsupported payment method: {$method}");
    }
}
