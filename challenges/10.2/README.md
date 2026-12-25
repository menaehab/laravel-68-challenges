# 10.2 Named Rate Limiter

**Topic:** Module 10: Middleware & Rate Limiting

## Purpose
Configure a named `exports` rate limiter capped at 5 requests per minute per user or IP and apply it exclusively to the export route.

## What You'll Learn
Defining named limiters with `RateLimiter::for()`, scoping limits per user/IP, verifying `429 Too Many Requests` + `Retry-After` headers, and testing time travel.

## Idea

A limit per user or IP.

## Statement

Create an `exports` limiter of 5 per minute on one route only.

## Detailed Contract

### Rate Limiter (`App\Providers\AppServiceProvider`)

- Register a named rate limiter `'exports'` in `AppServiceProvider::boot()` via `RateLimiter::for('exports', ...)`.
- Allow **5 requests per minute**, keyed by the authenticated user's ID when present, or the request IP address otherwise (`Limit::perMinute(5)->by((string) ($request->user()?->id ?: $request->ip()))`).

### Routes (`routes/api.php`)

- `POST /api/exports` -> protected by `middleware('throttle:exports')`, returns `200` JSON `{"status": "queued"}`.
- `GET /api/health` -> **not** rate limited by `exports`, returns `200` JSON `{"status": "ok"}`.

## Test Cases

- [ ] The sixth request gets 429 with Retry-After
- [ ] Another user is unaffected
- [ ] After travelling one minute it returns 200
- [ ] Other routes are not limited
