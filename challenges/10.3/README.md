# 10.3 Conditional GET

**Topic:** Module 10: Middleware & Rate Limiting

## Purpose
Compute a version-based ETag using one lightweight aggregate query, return `304 Not Modified` without loading full records when unchanged, and set `Cache-Control` from config.

## What You'll Learn
Implementing HTTP caching (`ETag`, `If-None-Match`, `304`, `Cache-Control`), invalidating ETags on updates/deletes, and saving database/bandwidth work on cache hits.

## Idea

A version-based ETag.

## Statement

Compute the ETag with one aggregate query, return 304 without loading the payload, and read max-age from config.

## Detailed Contract

### Schema & Model

- `articles` table: `id`, `title` (string), `body` (text), `timestamps`.
- `App\Models\Article` with `ArticleFactory`.

### Config (`config/etag.php`)

- Contains `max_age` (default `60`, read via `config('etag.max_age', 60)`).

### Route (`GET /api/articles`)

1. Run **one** aggregate query on `articles` (e.g., `COUNT(*)`, `MAX(updated_at)`, `MAX(id)`) to derive a deterministic version-based ETag (e.g., `'"' . sha1($count.'|'.$maxUpdatedAt.'|'.$maxId) . '"'`).
2. Set `ETag` and `Cache-Control: public, max-age=<config('etag.max_age')>` headers.
3. If the incoming `If-None-Match` header matches the computed ETag:
   - Return `304 Not Modified` with an **empty body** and **without** querying the article rows (total queries = **1**).
4. Otherwise:
   - Load the articles and return `200` JSON `{"data": [...]}` with `ETag` and `Cache-Control`.
5. Updating or deleting an article must change the computed ETag.

## Test Cases

- [ ] First request gives 200 with an ETag
- [ ] Matching If-None-Match gives 304 with no body
- [ ] A 304 runs one query
- [ ] Update or delete changes the ETag
- [ ] Cache-Control follows config
