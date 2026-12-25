# 7.3 Money Cast

**Topic:** Module 7: Eloquent Scopes, Casts & Soft Deletes

## Purpose
Create an immutable `Money` value object backed by integer piasters and a custom `MoneyCast` so currency arithmetic is exact with no floating-point drift.

## What You'll Learn
Designing immutable value objects, implementing Eloquent `CastsAttributes`, storing monetary values as integers, and validating currency/type mismatches.

## Idea

An immutable value object in piasters with exact integer arithmetic and a custom Eloquent cast.

## Statement

Create a `Money` value object supporting `add` and `multiply`, and a `MoneyCast` Eloquent cast that stores values as integers (piasters) in the database.

## Detailed Contract

### Value Object

- **Class:** `App\ValueObjects\Money` (`app/ValueObjects/Money.php`)
- **Properties:**
  - `public readonly int $piasters`
  - `public readonly string $currency` (default `'EGP'`)
- **Factory Methods:**
  - `public static function fromPiasters(int $piasters, string $currency = 'EGP'): self`
  - `public static function fromDecimal(string|int|float $amount, string $currency = 'EGP'): self`
    - Converts decimal amount (e.g. `'0.10'` or `12.50`) to integer piasters (`(int) round((float) $amount * 100)`).
- **Operations (Immutable — always return a new `Money` instance):**
  - `public function add(Money $other): self`
    - Throws `\InvalidArgumentException` if `$this->currency !== $other->currency`.
  - `public function multiply(int|float $factor): self`
    - Returns a new `Money` with `(int) round($this->piasters * $factor)` piasters and the same currency.
  - `public function toDecimal(): string`
    - Formats as 2-decimal string (e.g. `30` piasters -> `'0.30'`).
  - `public function equals(Money $other): bool`

### Custom Cast

- **Class:** `App\Casts\MoneyCast` (`app/Casts/MoneyCast.php`) implementing `Illuminate\Contracts\Database\Eloquent\CastsAttributes`.
- **`get(...)`:** returns `null` when `$value === null`; otherwise `Money::fromPiasters((int) $value)`.
- **`set(...)`:** returns `null` when `$value === null`; returns `$value->piasters` when `$value instanceof Money`; otherwise throws `\InvalidArgumentException`.

### Model & Table

- **Table:** `items` (`id`, `name`, `price` nullable integer, `timestamps`)
- **Model:** `App\Models\Item` (`app/Models/Item.php`) casts `price` to `MoneyCast::class`.

## Test Cases

- [ ] The database stores an integer (piasters)
- [ ] `0.10 + 0.20` equals exactly `0.30` (30 piasters)
- [ ] `null` stays `null` on save and load
- [ ] A wrong currency in `add()` or a wrong type passed to `MoneyCast` throws `\InvalidArgumentException`
- [ ] `Money` is immutable (`add` and `multiply` do not mutate the original object)
