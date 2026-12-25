# 4.2 Safe Sorting

**Topic:** Module 4: Query Builder & Retrieval

## Purpose
Allow clients to sort job listings by a strict whitelist of columns and directions while rejecting invalid or malicious inputs and breaking ties deterministically.

## What You'll Learn
Preventing SQL injection in dynamic `ORDER BY` clauses using strict whitelists, returning 422 on invalid sort parameters, and adding deterministic secondary ordering by `id`.

## Idea
Sorting from an explicit whitelist only, with deterministic tie-breaking.

## Statement
`GET /api/jobs?sort=salary&direction=desc`, allowing `salary`, `created_at` and `title`.

## Detailed Contract

### Database & Model (provided in starter)
- Table `job_listings`: `id`, `title` (string), `city` (string), `type` (string), `salary` (integer), `timestamps`.
- Model `App\Models\JobListing`.

### Route (`routes/api.php`)
| Method | URI | Controller Action |
|---|---|---|
| `GET` | `/api/jobs` | `JobController@index` |

### Validation & Sorting Rules
- `sort`: `nullable|in:salary,created_at,title` (default: `created_at`).
- `direction`: `nullable|in:asc,desc` (default: `asc`).
- Any disallowed `sort` (e.g. `password`, SQL injection payload) or `direction` (e.g. `xyz`) returns `422 Unprocessable Entity`.
- Applies `orderBy($sort, $direction)->orderBy('id', 'asc')` so ties are always ordered by `id` ascending.
- Returns `200 OK` with a JSON array of `JobListing` records.

## Test Cases
- [ ] Ascending and descending order are correct
- [ ] `sort=password` returns 422
- [ ] `direction=xyz` returns 422
- [ ] SQL injection attempt returns 422
- [ ] Ties are ordered by `id` ascending
