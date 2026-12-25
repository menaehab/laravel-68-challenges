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
        return new self($piasters, $currency);
    }

    public static function fromDecimal(string|int|float $amount, string $currency = 'EGP'): self
    {
        return new self((int) round((float) $amount * 100), $currency);
    }

    public function add(Money $other): self
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException('Currency mismatch.');
        }

        return new self($this->piasters + $other->piasters, $this->currency);
    }

    public function multiply(int|float $factor): self
    {
        return new self((int) round($this->piasters * $factor), $this->currency);
    }

    public function toDecimal(): string
    {
        return number_format($this->piasters / 100, 2, '.', '');
    }
}
