# 3.3 Departments & Parking

**Topic:** Module 3: Eloquent Relationships

## Purpose
Display a department with its employee count and all parking spots assigned to its employees, including employees without a spot.

## What You'll Learn
Using optional `hasOne`, traversing intermediate models with `hasManyThrough`, aggregating with `withCount()`, and keeping database query counts fixed.

## Idea
Optional `hasOne`, `hasManyThrough` and aggregate counts without N+1 queries.

## Statement
A `Department` has `Employee`s, and each may have a `ParkingSpot`. Show a department with its employee count and the parking spots reached through them.

## Detailed Contract

### Database (provided in starter)
- `departments`: `id`, `name`, `timestamps`.
- `employees`: `id`, `department_id` (FK -> `departments.id`), `name`, `timestamps`.
- `parking_spots`: `id`, `employee_id` (FK -> `employees.id`, unique), `code`, `timestamps`.

### Models
- **`App\Models\Department`**:
  - `employees(): HasMany`
  - `parkingSpots(): HasManyThrough` (`ParkingSpot::class` through `Employee::class`)
- **`App\Models\Employee`**:
  - `department(): BelongsTo`
  - `parkingSpot(): HasOne`
- **`App\Models\ParkingSpot`**:
  - `employee(): BelongsTo`

### Routes (`routes/api.php`)
| Method | URI | Controller Action |
|---|---|---|
| `GET` | `/api/departments/{department}` | `DepartmentController@show` |

### Behavior
- `GET /api/departments/{department}` returns `200` JSON with the department's attributes, `employees_count` (integer, `0` when empty), and `parking_spots` (array of parking spots belonging to that department's employees).
- Must keep the SQL query count fixed regardless of how many employees or parking spots the department has (no N+1 queries).

## Test Cases
- [ ] Employee without a spot returns `null` without errors
- [ ] `hasManyThrough` returns only that department's spots
- [ ] `employees_count` is correct and zero when empty
- [ ] Query count stays fixed regardless of employee count
