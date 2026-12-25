# 7.1 Local Scopes

**Topic:** Module 7: Eloquent Scopes, Casts & Soft Deletes

## Purpose
Add chainable query scopes (`upcoming`, `inCity`, `cheaperThan`) to an `Event` model that compose cleanly in any order.

## What You'll Learn
Writing reusable Eloquent local scopes with parameters and grouping conditions properly so `orWhere` clauses cannot leak across chained scopes.

## Idea

Chainable Eloquent local query scopes with parameters and safe `orWhere` grouping.

## Statement

Add three local scopes to the `Event` model: `upcoming`, `inCity($city)`, and `cheaperThan($price)`.

## Detailed Contract

### Database & Model

- **Table:** `events` (`id`, `title`, `city`, `price` unsigned integer, `is_free` boolean default `false`, `starts_at` dateTime, `timestamps`)
- **Model:** `App\Models\Event` (`app/Models/Event.php`)

### Local Scopes

1. **`scopeUpcoming(Builder $query): Builder`**
   - Includes events whose `starts_at` is greater than or equal to the current time (`starts_at >= now()`).
   - **Documented boundary:** An event starting at `now()` **is** considered upcoming.

2. **`scopeInCity(Builder $query, string $city): Builder`**
   - Filters events where `city = $city`.

3. **`scopeCheaperThan(Builder $query, int $price): Builder`**
   - Includes events where `price < $price` **OR** `is_free = true`.
   - **Important:** Group the `orWhere` inside a nested closure (`$query->where(fn (Builder $q) => ...)`) so it does not leak across other chained scopes like `inCity`.

## Test Cases

- [ ] Each scope works alone
- [ ] Any chaining order gives the same result
- [ ] An event starting at `now()` is included by `upcoming()`
- [ ] `orWhere` inside `cheaperThan()` does not break chained conditions
