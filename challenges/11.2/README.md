# 11.2 Settings Singleton

**Topic:** Module 11: Service Container & Dependency Injection

## Purpose
Build a request-scoped `SettingsService` that loads database settings once per request, provides typed `getInt`/`getBool` defaults, and supports in-memory request overrides.

## What You'll Learn
Understanding `scoped()` vs `singleton()` container lifetimes, memoizing database reads per request, and preventing state leakage across requests.

## Idea

Load once per request.

## Statement

`SettingsService` offers `getInt` and `getBool` with defaults and a request-only override.

## Detailed Contract

### Schema

- `settings` table: `id`, `key` (string, unique), `value` (string), `timestamps`.

### Service (`App\Services\SettingsService`)

- Registered in `AppServiceProvider::register()` using `$this->app->scoped(SettingsService::class)` so one instance is shared within a request and discarded between requests.
- Loads all rows from `settings` in a **single** query on first read and caches them in memory on the instance.
- Methods:
  - `getInt(string $key, int $default = 0): int`
  - `getBool(string $key, bool $default = false): bool`
  - `override(string $key, string|int|bool $value): void` — overrides the value in memory for the current request only (never writes to the database).

### Route (`GET /api/settings/check`)

- Resolves `SettingsService`.
- If query parameter `override_max` is provided, calls `$settings->override('max_items', (int) $request->query('override_max'))`.
- Returns `200` JSON:
  ```json
  {
    "max_items": 25,
    "feature_enabled": true
  }
  ```

## Test Cases

- [ ] One query however many reads
- [ ] A missing key returns the default
- [ ] Overrides are not saved to the database
- [ ] A new request does not see them (scoped)
