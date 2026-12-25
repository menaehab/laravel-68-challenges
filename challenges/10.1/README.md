# 10.1 Correlation ID

**Topic:** Module 10: Middleware & Rate Limiting

## Purpose
Attach middleware to the API group that propagates or generates an `X-Correlation-Id` header and writes exactly one structured log entry per request, even on 500 errors.

## What You'll Learn
Writing request/response middleware, storing metadata in request attributes, logging request duration and status reliably, and preserving headers on unhandled exceptions.

## Idea

Trace every request.

## Statement

Middleware on the `api` group reuses or generates `X-Correlation-Id`, stores it in request attributes and writes one log entry (method, path, status, duration).

## Detailed Contract

### Middleware (`App\Http\Middleware\CorrelationIdMiddleware`)

- Attached to the `api` middleware group in `bootstrap/app.php` (using `$middleware->api(prepend: [CorrelationIdMiddleware::class])`).
- Reads the incoming `X-Correlation-Id` header; if missing or empty, generates a UUID via `(string) Str::uuid()`.
- Stores the correlation ID on the request via `$request->attributes->set('correlation_id', $correlationId)`.
- Attaches `X-Correlation-Id` to the outgoing response headers (including `500` responses from throwing routes).
- Writes **exactly one** `Log::info('http.request', [...])` entry per request with context keys:
  - `correlation_id` (string)
  - `method` (string, e.g. `'GET'`)
  - `path` (string, e.g. `'api/ping'`)
  - `status` (int, e.g. `200` or `500`)
  - `duration_ms` (float/int >= 0)

### Routes (`routes/api.php`)

- `GET /api/ping` -> returns `200` JSON `{"ok": true, "correlation_id": $request->attributes->get('correlation_id')}`.
- `GET /api/boom` -> throws `new \RuntimeException('Simulated failure')`.

## Test Cases

- [ ] An incoming value is returned unchanged
- [ ] A UUID is generated when missing
- [ ] Exactly one log entry
- [ ] A throwing route is still logged as 500 with the header
