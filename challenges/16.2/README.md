# 16.2 Stale Cache

**Topic:** Module 16: External Integrations & Resilience

## Purpose
Serve currency exchange rates from cache (fresh for 5 minutes), fall back to stale cached rates with `degraded=true` for up to 1 hour during partner outages, and prevent cache stampedes.

## What You'll Learn
Implementing stale-while-error caching, cache locks (`Cache::lock()`) for stampede protection, graceful degradation, and returning 503 once stale data expires.

**Idea:** Cache with fallback and stampede protection.

**Statement:** Currency rates: fresh for 5 minutes, and if the partner is down serve the old value for up to one hour.

## Detailed Contract

### Config
- `config/rates.php`:
  - `url`: upstream partner URL (default `https://rates.example.test/api/rates`).
  - `fresh_seconds`: `300` (5 minutes).
  - `stale_seconds`: `3600` (1 hour).

### Endpoint
- `GET /api/rates` (`App\Http\Controllers\RatesController@index`)
- Upstream API returns:
  ```json
  {
    "base": "USD",
    "rates": { "EUR": 0.92, "GBP": 0.79 }
  }
  ```
- Caching & Stampede Protection:
  - Cache the payload alongside `fetched_at` (Unix timestamp) for `stale_seconds` (3600s).
  - If cached entry exists and `now()->timestamp - fetched_at < fresh_seconds` (300s):
    - Return `200 OK` with `{ "base": "...", "rates": { ... }, "degraded": false }` and make **zero** HTTP requests.
  - When fresh window has expired (or cache is cold):
    - Acquire a cache lock named `rates:refresh` (`Cache::lock('rates:refresh', 10)->get()`).
    - If the lock cannot be acquired (another refresh is in flight):
      - If a non-expired stale entry exists (`<= stale_seconds`), return it immediately with `degraded: true` and make **zero** HTTP requests.
      - Otherwise return `503 Service Unavailable`.
    - If the lock is acquired, call `Http::get(config('rates.url'))` and release the lock in `finally`:
      - On `2xx` response: update cache with fresh `fetched_at` and return `200 OK` with `degraded: false`.
      - On failure (non-2xx or exception): if cached data exists and is `<= stale_seconds` old, return `200 OK` with `degraded: true`; otherwise return `503 Service Unavailable`.

## Test Cases
- [ ] No HTTP within the fresh window
- [ ] One request after it expires
- [ ] On failure return stale data with `degraded=true`
- [ ] After one hour return 503
- [ ] The lock prevents repeated refreshes
