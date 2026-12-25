# 9.3 Role Middleware Group

**Topic:** Module 9: Authentication & Authorization

## Purpose
Protect an entire `/admin` route group with a custom role middleware so guests receive 401, regular users receive 403, and admins receive 200.

## What You'll Learn
Creating and aliasing custom route middleware in Laravel 13, applying middleware to route groups by default, and verifying route protection programmatically.

## Idea

Admin routes protected by default.

## Statement

Apply a role middleware to the admin route group.

## Detailed Contract

### Schema & Model

- `users` table includes a `role` column (string, default `'user'`).
- `UserFactory` provides `admin()` state (`role = 'admin'`).

### Middleware (`App\Http\Middleware\EnsureUserHasRole`)

- Signature: `handle(Request $request, Closure $next, string ...$roles): Response`
- If no user is authenticated, returns `401` JSON `{"message": "Unauthenticated."}`.
- If the authenticated user's `role` is not in `$roles`, returns `403` JSON `{"message": "Forbidden."}`.
- Registered in `bootstrap/app.php` with alias `'role' => EnsureUserHasRole::class`.

### Routes (`routes/api.php`)

- All routes under `/api/admin` must be inside a route group protected by `['auth:sanctum', 'role:admin']`:
  - `GET /api/admin/dashboard` -> `200` JSON `{"section": "dashboard"}`
  - `GET /api/admin/users` -> `200` JSON `{"users": [...]}`
  - `GET /api/admin/audit-logs` -> `200` JSON `{"logs": []}`

## Test Cases

- [ ] Guest gets 401
- [ ] Regular user gets 403
- [ ] Admin gets 200
- [ ] A test walks every `/admin` route and confirms the middleware
