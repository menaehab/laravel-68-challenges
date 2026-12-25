# 2.1 Gym Membership Records

**Topic:** Module 2: Eloquent Models & Migrations

## Purpose
Design and migrate `plans` and `members` tables with foreign key integrity, unique emails, default active status, and Eloquent model relationships.

## What You'll Learn
Writing reversible migrations (`up`/`down`), defining foreign key constraints, unique indexes, column defaults, and setting up a `belongsTo` Eloquent relationship.

## Idea
A first migration, model and `belongsTo` relationship.

## Statement
Create `plans` and `members` tables. A member has a `plan_id` foreign key, a unique `email` and a `status` defaulting to `active`. The model defines a `plan` relationship.

## Detailed Contract

### Migration (`database/migrations/2026_12_26_000001_create_plans_and_members_tables.php`)
- **`plans` table**:
  - `id` (primary key)
  - `name` (string)
  - `monthly_price` (decimal 8,2)
  - `timestamps`
- **`members` table**:
  - `id` (primary key)
  - `plan_id` (`foreignId('plan_id')->constrained('plans')`)
  - `name` (string)
  - `email` (string, unique)
  - `status` (string, default `'active'`)
  - `timestamps`
- **`down()`**: Drops `members` first, then `plans` (respecting foreign key order).

### Models
- `App\Models\Plan`: `$fillable = ['name', 'monthly_price']`, `members(): HasMany`.
- `App\Models\Member`: `$fillable = ['plan_id', 'name', 'email', 'status']`, `plan(): BelongsTo`.

## Test Cases
- [ ] `migrate` and `migrate:rollback` both succeed
- [ ] Duplicate email throws `QueryException`
- [ ] Default `status` is `active`
- [ ] `$member->plan` returns the correct `Plan`
- [ ] Unknown `plan_id` is rejected with `QueryException`
