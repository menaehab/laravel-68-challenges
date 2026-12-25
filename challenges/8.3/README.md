# 8.3 Error Envelope

**Topic:** Module 8: API Resources & Response Shaping

## Purpose
Standardize all API error responses (401, 403, 404, 422, 500) into a single `{error: {code, message, details}}` JSON envelope without leaking internals.

## What You'll Learn
Customizing Laravel exception rendering in `bootstrap/app.php`, formatting validation details cleanly, and sanitizing 500 server errors.

## Idea

One consistent JSON error shape for every API exception.

## Statement

Customize Laravel's exception handling in `bootstrap/app.php` so all `api/*` error responses for HTTP `401`, `403`, `404`, `422`, and `500` return the uniform envelope `{"error": {"code": ..., "message": ..., "details": ...}}`.

## Detailed Contract

### Exception Configuration

- **File:** `bootstrap/app.php` (`withExceptions(function (Exceptions $exceptions): void { ... })`)

### Envelope Shape

Every error response on `api/*` must match:

```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "The given data was invalid.",
    "details": {
      "email": ["The email field is required."]
    }
  }
}
```

### Status & Code Mapping

| HTTP Status | Exception | `error.code` | `error.details` |
|---|---|---|---|
| `401` | `AuthenticationException` | `UNAUTHENTICATED` | `null` |
| `403` | `AuthorizationException` / `AccessDeniedHttpException` | `FORBIDDEN` | `null` |
| `404` | `NotFoundHttpException` / `ModelNotFoundException` | `NOT_FOUND` | `null` |
| `422` | `ValidationException` | `VALIDATION_ERROR` | `$e->errors()` (field error map) |
| `500` | Any other unhandled `Throwable` | `INTERNAL_ERROR` | `null` |

### Security Rule for 500

- HTTP `500` responses must return a generic message (e.g. `"Internal server error."`) and must **never** leak stack traces, file paths, exception class names, or SQL query details.

### Demo Routes Provided in Starter

- `GET /api/error-demo/auth` (`auth:sanctum`) -> triggers `401`
- `GET /api/error-demo/forbidden` -> triggers `403`
- `GET /api/error-demo/not-found` -> triggers `404`
- `POST /api/error-demo/validate` -> triggers `422`
- `GET /api/error-demo/crash` -> triggers `500`

## Test Cases

- [ ] Every status (`401`, `403`, `404`, `422`, `500`) returns `{error: {code, message, details}}`
- [ ] `422` includes field validation details inside `error.details`
- [ ] `500` leaks no stack trace or SQL
- [ ] An unknown route (`/api/...`) returns `404` JSON in the error envelope
