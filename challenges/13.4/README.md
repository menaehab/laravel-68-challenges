# 13.4 Final Challenge: Podcast Network

**Topic:** Module 13: Query Optimisation & Data Access

## Purpose
Deliver a podcast network dashboard, sortable show listing, and resumable download CSV export, all within strict SQL query budgets.

## What You'll Learn
Combining SQL aggregation, subquery sorting with whitelist validation, query-count budgeting, and keyset-chunked resumable exports.

**Idea:** Dashboard, listing and export.

**Statement:** Build a network dashboard, a sortable show listing and a download export.

## Detailed Contract

### Schema & Models
- `shows`: `id`, `title`, `slug` (unique), `host_name`, `timestamps`.
- `episodes`: `id`, `show_id` (FK -> `shows.id`), `title`, `published_at` (timestamp, nullable), `duration_seconds` (unsigned integer), `timestamps`.
- `downloads`: `id`, `episode_id` (FK -> `episodes.id`), `country` (string 2), `downloaded_at` (timestamp), `timestamps`.
- Models:
  - `App\Models\Show`: `episodes()` (`HasMany`), `downloads()` (`HasManyThrough` `Download` through `Episode`).
  - `App\Models\Episode`: `show()` (`BelongsTo`), `downloads()` (`HasMany`).
  - `App\Models\Download`: `episode()` (`BelongsTo`).

### Endpoints
1. `GET /api/network/dashboard` (`App\Http\Controllers\NetworkDashboardController@index`)
   - Response `200 OK`:
     ```json
     {
       "shows_count": 10,
       "episodes_count": 42,
       "downloads_count": 1250,
       "top_shows": [
         { "id": 3, "title": "Deep Dive", "downloads_count": 400 }
       ]
     }
     ```
   - `top_shows` returns up to 5 shows ordered by `downloads_count` descending.
   - Query budget: at most 4 SQL queries regardless of data size.

2. `GET /api/shows` (`App\Http\Controllers\ShowController@index`)
   - Query parameters:
     - `sort`: one of `title`, `episodes_count`, `downloads_count`, `latest_episode_at` (default: `title`).
     - `direction`: `asc` or `desc` (default: `asc`).
     - `per_page`: integer 1..50 (default: `15`).
   - Disallowed `sort` or `direction` returns `422 Unprocessable Entity`.
   - Response `200 OK`:
     ```json
     {
       "data": [
         {
           "id": 1,
           "title": "Deep Dive",
           "slug": "deep-dive",
           "episodes_count": 5,
           "downloads_count": 120,
           "latest_episode_at": "2026-01-10 09:00:00"
         }
       ],
       "meta": {
         "current_page": 1,
         "last_page": 1,
         "per_page": 15,
         "total": 1
       }
     }
     ```
   - Query budget: at most 3 SQL queries regardless of data size.

### Artisan Command
3. `export:downloads {path} {--checkpoint=} {--chunk=100}` (`App\Console\Commands\ExportDownloadsCommand`)
   - Exports `downloads` ordered by `id` ascending into CSV at `{path}` with header:
     `id,episode_id,country,downloaded_at`
   - Saves last exported `id` to `{--checkpoint}` (default `{path}.checkpoint`) after each primary-key chunk.
   - Resumes cleanly from checkpoint without rewriting the header or duplicating rows.

## Test Cases
- [ ] Each endpoint has a query budget
- [ ] Figures match
- [ ] Export resumes without duplicates
- [ ] Disallowed sort gives 422
