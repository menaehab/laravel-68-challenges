# 10.4 Final Challenge: Transit Timetable

**Topic:** Module 10: Middleware & Rate Limiting

## Purpose
Build a station timetable API combining Correlation ID tracing, rate limiting, and ETag conditional GET in the proper middleware execution order.

## What You'll Learn
Ordering middleware so 429 and 304 responses still carry `X-Correlation-Id` and log once while avoiding unnecessary database payload queries.

## Idea

All three together in the right order.

## Statement

A station timetable API with correlation id, limiter and ETag.

## Detailed Contract

### Schema & Model

- `trips` table: `id`, `station_code` (string, indexed), `line` (string), `destination` (string), `departs_at` (string), `timestamps`.
- `App\Models\Trip` with `TripFactory`.

### Middleware Ordering & Rate Limiting

1. `App\Http\Middleware\CorrelationIdMiddleware` is prepended to the `api` middleware group in `bootstrap/app.php` so it wraps **both** rate-limiting (`429`) and conditional GET (`304`) responses:
   - Reuses incoming `X-Correlation-Id` or generates a UUID.
   - Stores it in `$request->attributes->set('correlation_id', $id)`.
   - Attaches `X-Correlation-Id` to every response (including `200`, `304`, and `429`).
   - Writes **exactly one** `Log::info('http.request', [...])` entry per request (`correlation_id`, `method`, `path`, `status`, `duration_ms`).
2. Named rate limiter `'timetable'` registered in `AppServiceProvider::boot()`:
   - 5 requests per minute per authenticated user ID or IP address.
3. Route `GET /api/stations/{stationCode}/timetable` protected by `throttle:timetable`:
   - Computes a version-based ETag for that `station_code` with **one** aggregate query (`COUNT(*)`, `MAX(updated_at)`, `MAX(id)`).
   - If `If-None-Match` matches, returns `304 Not Modified` with `ETag`, `X-Correlation-Id`, and empty body **without** loading the trip rows (1 query total).
   - Otherwise loads the station's trips and returns `200` JSON `{"station": "<stationCode>", "trips": [...]}` with `ETag` and `X-Correlation-Id`.

## Test Cases

- [ ] 429 carries X-Correlation-Id
- [ ] 304 carries X-Correlation-Id
- [ ] Every request has one log entry
- [ ] The limit resets after the window
- [ ] 304 does not load the trips
