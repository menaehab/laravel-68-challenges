# 9.2 Note Policy

**Topic:** Module 9: Authentication & Authorization

## Purpose
Authorize note viewing, updating, and deleting so only the note owner or an admin can access a note, returning 403 for strangers and 404 for missing records.

## What You'll Learn
Writing Laravel Policies with ownership checks and admin overrides (`before()`), and distinguishing 403 Forbidden from 404 Not Found.

## Idea

Resource ownership with an admin override.

## Statement

Create `NotePolicy`: the owner or an admin can view, update and delete.

## Detailed Contract

### Schema & Models

- `users` table includes a `role` column (string, default `'user'`). Admins have `role = 'admin'`.
- `notes` table: `id`, `user_id` (foreign key to `users.id`), `title` (string), `body` (text), `timestamps`.
- `App\Models\Note` belongs to `App\Models\User`.

### Policy (`App\Policies\NotePolicy`)

- `before(User $user, string $ability): ?bool`: returns `true` when `$user->isAdmin()`, otherwise `null`.
- `view(User $user, Note $note): bool`: allows the owner (`$note->user_id === $user->id`).
- `update(User $user, Note $note): bool`: allows the owner (`$note->user_id === $user->id`).
- `delete(User $user, Note $note): bool`: allows the owner (`$note->user_id === $user->id`).

### Routes (`routes/api.php`, all under `auth:sanctum`)

- `GET /api/notes/{note}` -> authorizes `view`, returns `200` with the note JSON.
- `PATCH /api/notes/{note}` -> authorizes `update`, validates `title` / `body`, updates the note, returns `200` with the updated note JSON.
- `DELETE /api/notes/{note}` -> authorizes `delete`, deletes the note, returns `200` with `{"deleted": true}`.
- A stranger requesting an existing note must receive `403`, **not** `404`.
- A missing note ID must receive `404`.

## Test Cases

- [ ] Owner gets 200
- [ ] A stranger gets 403, not 404
- [ ] Admin gets 200
- [ ] A missing record gives 404
