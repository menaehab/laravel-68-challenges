# 4.1 Optional Filters

**Topic:** Module 4: Query Builder & Retrieval

## Purpose
Build a job listing endpoint that dynamically filters by city, job type, and minimum salary only when each query parameter is provided.

## What You'll Learn
Applying conditional query clauses cleanly with `when()`, distinguishing `0` from empty/missing values, and combining multiple optional `AND` filters.

## Idea
Apply query filters conditionally with `when()` only when present.

## Statement
`GET /api/jobs` filters by `city`, `type` and `min_salary` using `when()`.

## Detailed Contract

### Database & Model (provided in starter)
- Table `job_listings` (named `job_listings` to avoid colliding with Laravel's queue `jobs` table):
  - `id`, `title` (string), `city` (string), `type` (string), `salary` (integer, nullable), `timestamps`.
- Model `App\Models\JobListing` with `$fillable = ['title', 'city', 'type', 'salary']`.

### Route (`routes/api.php`)
| Method | URI | Controller Action |
|---|---|---|
| `GET` | `/api/jobs` | `JobController@index` |

### Behavior
- Query parameters:
  - `city`: exact match on `city` when filled.
  - `type`: exact match on `type` when filled.
  - `min_salary`: `salary >= min_salary` when filled. Note that `min_salary=0` **must** count as a present filter (excluding jobs with `salary = null` or `< 0`).
- Empty values (`?city=&type=&min_salary=`) are ignored.
- Multiple active filters combine with `AND`.
- When no filters are provided, all job listings are returned.
- Returns `200 OK` with a JSON array of matching `JobListing` records.

## Test Cases
- [ ] No filters returns everything
- [ ] Each filter (`city`, `type`, `min_salary`) works alone
- [ ] Filters combine with AND
- [ ] `min_salary=0` counts as a filter
- [ ] Empty query values are ignored
