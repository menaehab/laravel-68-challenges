# 7.2 Global Scope

**Topic:** Module 7: Eloquent Scopes, Casts & Soft Deletes

## Purpose
Automatically hide draft articles across all standard queries and relationships via `PublishedScope`, while giving admins an explicit bypass endpoint.

## What You'll Learn
Implementing and registering Eloquent Global Scopes and bypassing them intentionally with `withoutGlobalScope()` when needed.

## Idea

An always-on Eloquent Global Scope with a documented bypass for admin views.

## Statement

Apply `PublishedScope` to the `Article` model so only published articles are visible by default, and expose an admin endpoint using `withoutGlobalScope(PublishedScope::class)` to view all articles including drafts.

## Detailed Contract

### Database & Models

- **Table:** `articles` (`id`, `author_id` FK -> `users.id`, `title`, `body`, `published_at` nullable dateTime, `timestamps`)
- **Model:** `App\Models\Article` (`app/Models/Article.php`) — applies `App\Models\Scopes\PublishedScope`.
- **Model:** `App\Models\User` (`app/Models/User.php`) — has `articles(): HasMany` relation (`foreignKey: 'author_id'`).

### Global Scope

- **Class:** `App\Models\Scopes\PublishedScope` (`app/Models/Scopes/PublishedScope.php`)
- Implements `Illuminate\Database\Eloquent\Scope`.
- Filters `whereNotNull('published_at')->where('published_at', '<=', now())`.

### Endpoints

- `GET /api/articles` -> `ArticleController@index`: returns published articles (`Article::all()`).
- `GET /api/articles/{article}` -> `ArticleController@show`: returns a single published article (drafts naturally return `404` via route model binding).
- `GET /api/admin/articles` -> `ArticleController@adminIndex`: bypasses `PublishedScope` via `Article::withoutGlobalScope(PublishedScope::class)->get()` and returns all articles.

## Test Cases

- [ ] Drafts (null or future `published_at`) are not listed in `GET /api/articles`
- [ ] Showing a draft via `GET /api/articles/{id}` returns 404
- [ ] Admin endpoint `GET /api/admin/articles` sees everything (published and drafts)
- [ ] `$author->articles` applies `PublishedScope` and excludes drafts
