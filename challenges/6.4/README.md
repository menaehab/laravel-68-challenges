# 6.4 Final Challenge: Tutoring Marketplace

**Topic:** Module 6: Validation & Form Requests

## Purpose
Validate tutor registration, profile updates, and lesson booking requests (future start time, 60 or 90 minute duration, and a subject the tutor actually teaches).

## What You'll Learn
Combining Form Requests, custom domain rules, `Rule::in`, date comparison rules, unique-ignore updates, and guaranteeing zero database writes on validation failure.

## Idea

Combine all validation tools: shared Form Requests, custom rules, conditional uniqueness, and atomic validation before persistence.

## Statement

Build endpoints for tutor signup, tutor profile update, and student lesson requests (requiring a future start time, duration of 60 or 90 minutes, and a subject that the tutor actually teaches).

## Detailed Contract

### Database & Models

- **`tutors`** (`App\Models\Tutor`):
  - `id`
  - `name` (string)
  - `email` (string, unique)
  - `subjects` (json array of strings, cast to `array`)
  - `hourly_rate` (unsigned integer)
  - `timestamps`
- **`lessons`** (`App\Models\Lesson`):
  - `id`
  - `tutor_id` (foreignId -> `tutors.id`, cascadeOnDelete)
  - `student_name` (string)
  - `subject` (string)
  - `scheduled_at` (dateTime, cast to `datetime`)
  - `duration_minutes` (unsignedSmallInteger)
  - `timestamps`

### Form Requests

1. **`App\Http\Requests\SaveTutorRequest`** (shared for create and update):
   - `name`: `['required', 'string', 'min:3', 'max:80']`
   - `email`: `['required', 'email', Rule::unique('tutors', 'email')->ignore($this->route('tutor'))]`
   - `subjects`: `['required', 'array', 'min:1']`
   - `subjects.*`: `['required', 'string', 'max:50']`
   - `hourly_rate`: `['required', 'integer', 'min:50']`

2. **`App\Http\Requests\StoreLessonRequest`**:
   - `student_name`: `['required', 'string', 'min:2', 'max:80']`
   - `subject`: `['required', 'string', Rule::in($this->route('tutor')->subjects ?? [])]` (or a custom rule checking the tutor's subjects)
   - `scheduled_at`: `['required', 'date', 'after:now']`
   - `duration_minutes`: `['required', 'integer', 'in:60,90']`

### Endpoints

- `POST /api/tutors` -> `TutorController@store` (201 Created)
- `PUT /api/tutors/{tutor}` -> `TutorController@update` (200 OK)
- `POST /api/tutors/{tutor}/lessons` -> `LessonController@store` (201 Created)

### Error Structure

All validation failures return HTTP `422` with standard JSON:

```json
{
  "message": "...",
  "errors": {
    "field_name": ["..."]
  }
}
```

## Test Cases

- [ ] A past `scheduled_at` time gives 422
- [ ] A subject the tutor does not teach gives 422
- [ ] Updating a tutor with the same email succeeds (200)
- [ ] A validation failure writes nothing to the database
- [ ] The `errors` structure in 422 responses is valid
