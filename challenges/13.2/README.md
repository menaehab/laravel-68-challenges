# 13.2 Computed Listing

**Topic:** Module 13: Query Optimisation & Data Access

## Purpose
Build a paginated, sortable course listing with student counts and latest enrolment timestamps computed directly in SQL without loading enrolments into memory.

## What You'll Learn
Using `withCount()`, `withMax()` / correlated subqueries, sorting across paginated pages in SQL, and enforcing fixed query counts.

**Idea:** Aggregates and subqueries in the database.

**Statement:** A paginated, sortable course list with student count and latest enrolment.

## Detailed Contract

### Schema & Models
- `courses`: `id`, `title`, `slug` (unique), `timestamps`.
- `enrolments`: `id`, `course_id` (FK -> `courses.id`), `user_id` (FK -> `users.id`), `enrolled_at` (timestamp), `timestamps`.
- `App\Models\Course`: `enrolments()` (`HasMany` `Enrolment`).
- `App\Models\Enrolment`: `course()` (`BelongsTo` `Course`), `user()` (`BelongsTo` `User`).

### Endpoint
- `GET /api/courses` (`App\Http\Controllers\CourseController@index`)
- Query parameters:
  - `sort`: one of `title`, `students_count`, `latest_enrolment_at` (default: `title`).
  - `direction`: `asc` or `desc` (default: `asc`).
  - `per_page`: integer between 1 and 50 (default: `15`).
  - `page`: integer >= 1 (default: `1`).
- Invalid `sort` or `direction` returns `422 Unprocessable Entity`.
- Response `200 OK`:
  ```json
  {
    "data": [
      {
        "id": 1,
        "title": "Laravel Mastery",
        "slug": "laravel-mastery",
        "students_count": 12,
        "latest_enrolment_at": "2026-01-10 14:30:00"
      }
    ],
    "meta": {
      "current_page": 1,
      "last_page": 2,
      "per_page": 15,
      "total": 20
    }
  }
  ```

### Requirements
- Compute `students_count` and `latest_enrolment_at` in SQL (e.g. `withCount` / `withMax` or subqueries).
- Sorting must happen in SQL across all pages.
- A course with no enrolments must have `students_count: 0` and `latest_enrolment_at: null`.
- Never eager-load or lazy-load `enrolments` into memory.
- Query count must remain fixed (at most 2 queries: pagination count + page select) regardless of the number of courses or enrolments.

## Test Cases
- [ ] Sorting is correct across all pages
- [ ] A course without students shows zero and null
- [ ] Enrolments are not loaded into memory
- [ ] Fixed query count
