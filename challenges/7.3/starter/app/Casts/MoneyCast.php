<?php

namespace App\Casts;

use App\ValueObjects\Money;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * @implements CastsAttributes<Money|null, Money|null>
 */
class MoneyCast implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Money
    {
        // TODO: Return null if $value is null, otherwise Money::fromPiasters((int) $value).
        return null;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?int
    {
        // TODO: Return null if $value is null, $value->piasters if Money, else throw InvalidArgumentException.
        return null;
    }
}
