# 2.2 Casts & Fillable

**Topic:** Module 2: Eloquent Models & Migrations

## Purpose
Configure a `Product` model so dates, booleans, 2-decimal prices, and JSON specs are properly typed while preventing mass-assignment of protected flags like `is_featured`.

## What You'll Learn
Using Eloquent attribute casting (`date`, `boolean`, `decimal:2`, `array`) and enforcing mass-assignment protection via `$fillable`.

## Idea
Correct data types and mass-assignment protection.

## Statement
Create a `Product` model with `released_on`, `is_active`, `price` cast as `decimal:2` and `specs` as JSON. Define `fillable` without `is_featured`.

## Detailed Contract

### Database (provided in starter)
- Table `products`:
  - `id`
  - `name` (string)
  - `released_on` (date)
  - `is_active` (boolean, default `true`)
  - `price` (decimal 10,2)
  - `specs` (json, nullable)
  - `is_featured` (boolean, default `false`)
  - `timestamps`

### Model (`App\Models\Product`)
- `$fillable`: `['name', 'released_on', 'is_active', 'price', 'specs']` (must NOT include `is_featured`).
- `casts()`:
  - `released_on` => `'date'`
  - `is_active` => `'boolean'`
  - `price` => `'decimal:2'`
  - `specs` => `'array'`
  - `is_featured` => `'boolean'`

## Test Cases
- [ ] `released_on` returns a `Carbon` instance
- [ ] `is_active` returns a real `bool`
- [ ] `price` returns a `string` with 2 decimals
- [ ] `specs` is stored and returned as an `array`
- [ ] Sending `is_featured` to `create()` does not change it
