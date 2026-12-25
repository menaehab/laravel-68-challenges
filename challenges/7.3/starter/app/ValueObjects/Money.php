<?php

namespace App\ValueObjects;

use InvalidArgumentException;

final readonly class Money
{
    public function __construct(
        public int $piasters,
        public string $currency = 'EGP',
    ) {}

    public static function fromPiasters(int $piasters, string $currency = 'EGP'): self
    {
        // TODO: Return a new Money instance.
        return new self(0, $currency);
    }

    public static function fromDecimal(string|int|float $amount, string $currency = 'EGP'): self
    {
        // TODO: Convert decimal amount to integer piasters accurately.
        return new self(0, $currency);
    }

    public function add(Money $other): self
    {
        // TODO: Throw InvalidArgumentException on currency mismatch; return new Money with summed piasters.
        return new self(0, $this->currency);
    }

    public function multiply(int|float $factor): self
    {
        // TODO: Return new Money with rounded multiplied piasters.
        return new self(0, $this->currency);
    }

    public function toDecimal(): string
    {
        // TODO: Format piasters as 2-decimal string (e.g. '0.30').
        return '0.00';
    }

    public function equals(Money $other): bool
    {
        return $this->piasters === $other->piasters && $this->currency === $other->currency;
    }
}
