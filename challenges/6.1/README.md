# 6.1 Signup Rules

**Topic:** Module 6: Validation & Form Requests

## Purpose
Validate user registration payloads with name length bounds, unique emails, confirmed passwords, and optional Egyptian phone numbers.

## What You'll Learn
Applying Laravel inline validation rules (`min`, `max`, `email`, `unique`, `confirmed`, `nullable`, `regex`) and returning 201 on valid creation or 422 on failure.

## Idea

Basic inline validation rules.

## Statement

Implement `POST /api/signup` with inline validation: a `name` of 3 to 50 characters, a valid unique `email`, a confirmed `password` of at least 8 characters, and an optional `phone` in Egyptian mobile format.

## Detailed Contract

### Endpoint

- **Route:** `POST /api/signup`
- **Controller:** `App\Http\Controllers\SignupController@store`

### Database

- Uses the `users` table with an additional nullable `phone` string column (migration provided in starter).

### Validation Rules

| Field | Rules |
|---|---|
| `name` | required, string, min 3, max 50 |
| `email` | required, valid email, unique in `users.email` |
| `password` | required, string, min 8, confirmed (`password_confirmation` must match) |
| `phone` | optional (`nullable`), string, Egyptian mobile format: `/^01[0125][0-9]{8}$/` (11 digits starting with `010`, `011`, `012`, or `015`) |

### Response

- **201 Created** on success:
  ```json
  {
    "id": 1,
    "name": "Salma",
    "email": "salma@example.com",
    "phone": "01012345678"
  }
  ```
- **422 Unprocessable Entity** on validation failure with Laravel's standard `errors` structure.

## Test Cases

- [ ] Valid data returns 201 and persists the user
- [ ] Duplicate email gives 422
- [ ] Mismatched `password_confirmation` gives 422
- [ ] Bad phone gives 422 and a missing/null phone is accepted
- [ ] Name lengths 3 and 50 are accepted (2 and 51 fail with 422)
