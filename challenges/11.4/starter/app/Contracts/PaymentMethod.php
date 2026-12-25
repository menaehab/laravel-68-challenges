<?php

namespace App\Contracts;

interface PaymentMethod
{
    public function name(): string;

    /**
     * @return array{method: string, total_cents: int, status: string}
     */
    public function pay(int $totalCents): array;
}
