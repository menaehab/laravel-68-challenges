# 9.4 Final Challenge: Recipe Community

**Topic:** Module 9: Authentication & Authorization

## Purpose
Combine Sanctum token abilities (`recipes:read`, `recipes:write`), ownership policies, and moderator-only moderation routes in a recipe community API.

## What You'll Learn
Layering authentication, token ability enforcement, resource policies, and role-based middleware together without authorization gaps.

## Idea

Tokens, policy and roles.

## Statement

Recipes use `recipes:read` and `recipes:write` tokens, editing needs ownership and the write ability, and moderation routes are for moderators.

## Detailed Contract

### Schema & Models

- `users` table has a `role` column (string, default `'user'`; supports `'user'`, `'moderator'`, `'admin'`).
- `recipes` table: `id`, `user_id` (foreign key to `users.id`), `title` (string), `instructions` (text), `is_hidden` (boolean, default `false`), `timestamps`.

### Authentication & Token Management (`routes/api.php`)

- `POST /api/auth/login`:
  - Accepts `email`, `password`, optional `device_name` (default `'api'`), optional `abilities` (default `['recipes:read']`).
  - Returns `401` on invalid credentials.
  - Returns `200` JSON: `{"token_id": <id>, "token": "<plainTextToken>", "abilities": [...]}`.
- `DELETE /api/auth/tokens/{tokenId}` (`auth:sanctum`):
  - Revokes **only** the token with ID `{tokenId}` belonging to the authenticated user.
  - Returns `404` if no matching token belongs to the user, or `200` JSON `{"revoked": true}`.

### Recipes (`auth:sanctum`)

- `GET /api/recipes` (requires token ability `recipes:read`):
  - Returns `403` if token lacks `recipes:read`.
  - Returns `200` JSON array/list of non-hidden recipes (`{"data": [...]}`).
- `POST /api/recipes` (requires token ability `recipes:write`):
  - Returns `403` if token lacks `recipes:write`.
  - Validates `title` and `instructions`, creates a recipe owned by the user, returns `201`.
- `PATCH /api/recipes/{recipe}` (requires **both** `recipes:write` ability **and** ownership via `RecipePolicy::update`):
  - Owner with `recipes:read` only -> `403`.
  - Stranger with `recipes:write` -> `403`.
  - Owner with `recipes:write` -> updates and returns `200`.

### Moderation (`auth:sanctum`, `role:moderator`)

- `App\Http\Middleware\EnsureUserHasRole` aliased as `'role'` in `bootstrap/app.php`.
- `POST /api/moderation/recipes/{recipe}/hide`:
  - Marks `is_hidden = true`, returns `200` with the updated recipe JSON.
- `POST /api/moderation/recipes/{recipe}/unhide`:
  - Marks `is_hidden = false`, returns `200` with the updated recipe JSON.
- Regular users (non-moderators) receive `403`.

## Test Cases

- [ ] Owner with a read-only token gets 403
- [ ] A stranger with write gets 403
- [ ] A moderator can hide a recipe
- [ ] A user cannot reach moderation
- [ ] Only the chosen token is revoked
