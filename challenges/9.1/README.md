# 9.1 Personal Access Tokens

**Topic:** Module 9: Authentication & Authorization

## Purpose
Implement Sanctum token login with scoped abilities and logout that revokes only the current device token.

## What You'll Learn
Issuing Sanctum personal access tokens with abilities, protecting routes with `auth:sanctum` and ability checks, and revoking `currentAccessToken()` selectively.

## Idea

Login with Sanctum.

## Statement

Login issues a token with abilities, and logout revokes only the current one.

## Detailed Contract

### Routes (`routes/api.php`)

1. `POST /api/auth/login` (public)
   - Request JSON:
     - `email` (required, email)
     - `password` (required, string)
     - `device_name` (optional, string, default `"api"`)
     - `abilities` (optional, array of strings, default `["*"]`)
   - Invalid credentials return `401` JSON: `{"message": "Invalid credentials."}`.
   - Valid credentials create a Sanctum personal access token via `$user->createToken($deviceName, $abilities)` and return `200` JSON:
     ```json
     {
       "token": "<plainTextToken>",
       "abilities": ["..."]
     }
     ```
2. `POST /api/auth/logout` (`auth:sanctum`)
   - Revokes **only** the current access token (`$request->user()->currentAccessToken()->delete()`).
   - Returns `200` JSON: `{"message": "Logged out."}`.
3. `GET /api/me` (`auth:sanctum`)
   - Returns `200` JSON with the authenticated user's `id`, `name`, and `email`.
4. `POST /api/reports/export` (`auth:sanctum`)
   - Requires the token to have the `reports:export` ability (`$request->user()->tokenCan('reports:export')`).
   - If the token lacks `reports:export`, returns `403` JSON: `{"message": "Forbidden."}`.
   - Otherwise returns `200` JSON: `{"status": "exported"}`.

## Test Cases

- [ ] Wrong password gives 401
- [ ] No token gives 401
- [ ] Logout keeps other device tokens
- [ ] A revoked token gives 401
- [ ] A missing ability gives 403
