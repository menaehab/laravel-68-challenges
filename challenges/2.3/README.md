# 2.3 Accessors & Mutators

**Topic:** Module 2: Eloquent Models & Migrations

## Purpose
Normalize incoming `Contact` data (lowercased/trimmed email and digits-only phone) on write and expose a clean computed `full_name` attribute on read.

## What You'll Learn
Writing modern Laravel `Attribute::make()` accessors and mutators, sanitizing data before database persistence, and safely handling `null` values.

## Idea
Clean data on the way in and format it on the way out.

## Statement
In a `Contact` model, store `email` lowercased and trimmed and `phone` as digits only, and compute `full_name` from `first_name` and `last_name`.

## Detailed Contract

### Database (provided in starter)
- Table `contacts`:
  - `id`
  - `first_name` (string, nullable)
  - `last_name` (string, nullable)
  - `email` (string, nullable)
  - `phone` (string, nullable)
  - `timestamps`

### Model (`App\Models\Contact`)
- `$fillable = ['first_name', 'last_name', 'email', 'phone']`.
- **`email` mutator**: When non-null, trims leading/trailing whitespace and converts to lowercase before saving to the database. When `null`, stores `null`.
- **`phone` mutator**: When non-null, strips all non-digit characters (`[^0-9]`) before saving to the database. When `null`, stores `null`.
- **`full_name` accessor**: Computes the combined `first_name` and `last_name` separated by a single space, with no leading, trailing, or double spaces. Handles `null` values without error (returns `''` when both are null).

## Test Cases
- [ ] The raw database value of `email` is lowercased and trimmed
- [ ] A formatted phone number is stored in the database as digits only
- [ ] `full_name` has no extra spaces
- [ ] `null` values for any field cause no error
