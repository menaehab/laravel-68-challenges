# 13.1 Fix N+1

**Topic:** Module 13: Query Optimisation & Data Access

## Purpose
Eliminate N+1 queries on a posts listing endpoint that displays each post's author and its latest 3 approved comments.

## What You'll Learn
Constrained eager loading with selected columns, per-parent limits, excluding unapproved records in SQL, and verifying zero lazy loading with `Model::preventLazyLoading()`.

**Idea:** Eager loading with selected columns.

**Statement:** List posts with their author and the last 3 approved comments.

## Detailed Contract

### Schema & Models
- `users`: default Laravel `users` table (`id`, `name`, `email`, ...).
- `posts`: `id`, `user_id` (FK -> `users.id`), `title`, `body`, `timestamps`.
- `comments`: `id`, `post_id` (FK -> `posts.id`), `user_id` (FK -> `users.id`), `body`, `approved` (boolean, default `false`), `timestamps`.
- `App\Models\Post`: `author()` (`BelongsTo` `User` via `user_id`), `comments()` (`HasMany` `Comment`).
- `App\Models\Comment`: `post()` (`BelongsTo` `Post`), `author()` (`BelongsTo` `User` via `user_id`).

### Endpoint
- `GET /api/posts` (`App\Http\Controllers\PostController@index`)
- Response `200 OK`:
  ```json
  {
    "data": [
      {
        "id": 1,
        "title": "Post Title",
        "author": {
          "id": 1,
          "name": "Author Name"
        },
        "comments": [
          {
            "id": 10,
            "body": "Latest approved comment",
            "created_at": "2026-01-01T12:00:00.000000Z"
          }
        ]
      }
    ]
  }
  ```

### Requirements
- Only comments with `approved = true` are returned.
- At most 3 comments per post, ordered newest first (`id` descending).
- Eager load `author` (selecting `id,name`) and the constrained `comments` relation so the query count stays constant whether there are 2 or 50 posts.
- Must work with `Model::preventLazyLoading(true)` enabled without throwing `LazyLoadingViolationException`.

## Test Cases
- [ ] Same query count for 2 or 50 posts
- [ ] 3 comments per post (latest approved)
- [ ] Unapproved comments are excluded
- [ ] `preventLazyLoading` does not throw
