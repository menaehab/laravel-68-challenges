# 3.4 Final Challenge: Cooking School

**Topic:** Module 3: Eloquent Relationships

## Purpose
Model a full cooking school domain spanning campuses, chefs, optional chef profiles, cooking classes, and student bookings with pivot status and payment amounts.

## What You'll Learn
Combining `belongsTo`, `hasOne`, `hasMany`, `hasManyThrough`, `belongsToMany` with pivot fields, delete restrictions, and `withCount` in a realistic multi-table schema.

## Idea
Every relationship type in one cohesive domain.

## Statement
Build `Campus`, `Chef`, `ChefProfile`, `CookingClass` and `Student`. A chef belongs to a campus and has an optional profile, classes belong to chefs, and students book through a pivot with `status` and `paid_amount`.

## Detailed Contract

### Database (provided in starter)
- `campuses`: `id`, `name`, `city`, `timestamps`
- `chefs`: `id`, `campus_id` (FK -> `campuses.id`), `name`, `timestamps`
- `chef_profiles`: `id`, `chef_id` (FK -> `chefs.id`, unique), `bio`, `specialty`, `timestamps`
- `cooking_classes`: `id`, `chef_id` (FK -> `chefs.id`, `restrictOnDelete`), `title`, `scheduled_at`, `timestamps`
- `students`: `id`, `name`, `email` (unique), `timestamps`
- `cooking_class_student`: `id`, `cooking_class_id` (FK), `student_id` (FK), `status` (default `'booked'`), `paid_amount` (decimal 8,2), `timestamps`, unique `(cooking_class_id, student_id)`

### Models & Relationships
- **`App\Models\Campus`**: `chefs(): HasMany`, `cookingClasses(): HasManyThrough` (`CookingClass` through `Chef`)
- **`App\Models\Chef`**: `campus(): BelongsTo`, `profile(): HasOne` (`ChefProfile`), `cookingClasses(): HasMany`
- **`App\Models\ChefProfile`**: `chef(): BelongsTo`
- **`App\Models\CookingClass`**: `chef(): BelongsTo`, `students(): BelongsToMany` (`withPivot('status', 'paid_amount')->withTimestamps()`)
- **`App\Models\Student`**: `cookingClasses(): BelongsToMany` (`withPivot('status', 'paid_amount')->withTimestamps()`)

### Routes (`routes/api.php`)
| Method | URI | Controller Action | Behavior |
|---|---|---|---|
| `GET` | `/api/classes` | `CookingClassController@index` | Returns `200` JSON array of classes with `students_count`. |
| `POST` | `/api/classes/{cookingClass}/bookings` | `BookingController@store` | Validates `student_id` (`required\|exists:students,id`), `paid_amount` (`required\|numeric\|min:0`), `status` (`nullable\|string`). Books the student without creating duplicate pivot rows (`syncWithoutDetaching`). Returns `201` (or `200`). |
| `DELETE` | `/api/classes/{cookingClass}/bookings/{student}` | `BookingController@cancel` | Detaches the student from the class while keeping the `Student` record. Returns `204`. |

## Test Cases
- [ ] `Campus` gets its classes through `hasManyThrough`
- [ ] A duplicate booking is not added
- [ ] Cancelling removes the booking and keeps the student
- [ ] Deleting a chef with classes is rejected (`QueryException`)
- [ ] `students_count` per class is correct
