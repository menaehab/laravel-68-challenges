# 8.1 Member Resource

**Topic:** Module 8: API Resources & Response Shaping

## Purpose
Shape member API responses through `MemberResource` so only `id`, `full_name`, and formatted `joined_at` are exposed while hiding sensitive fields.

## What You'll Learn
Creating Eloquent API Resources (`JsonResource`), formatting dates consistently, preventing accidental leakage of internal columns, and wrapping collections in `data`.

## Idea

A fixed, strict JSON shape using an Eloquent API Resource.

## Statement

Create `MemberResource` returning only `id`, `full_name`, and `joined_at` formatted as `Y-m-d`, hiding all sensitive and extra model attributes such as `password` and `created_at`.

## Detailed Contract

### API Resource

- **Class:** `App\Http\Resources\MemberResource` (`app/Http/Resources/MemberResource.php`)
- **Output Keys (exact):**
  ```json
  {
    "id": 1,
    "full_name": "Amina Hassan",
    "joined_at": "2026-03-15"
  }
  ```
  - `id`: `$this->id`
  - `full_name`: `$this->name`
  - `joined_at`: `$this->created_at->format('Y-m-d')`

### Endpoints

- `GET /api/members` -> `MemberController@index`: returns `MemberResource::collection(User::all())` (wrapped in `data`).
- `GET /api/members/{user}` -> `MemberController@show`: returns `new MemberResource($user)` (wrapped in `data`).

## Test Cases

- [ ] Response contains strictly `id`, `full_name`, and `joined_at`
- [ ] `password` and `created_at` are hidden
- [ ] `joined_at` uses the `Y-m-d` date format
- [ ] Lists (`GET /api/members`) are wrapped in `data`
