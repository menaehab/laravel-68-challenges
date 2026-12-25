# 2.4 Final Challenge: Clinic Records

**Topic:** Module 2: Eloquent Models & Migrations

## Purpose
Build `Patient` and `Visit` models with auto-generated immutable patient codes, cascading visit cleanup on delete, and a composite database index.

## What You'll Learn
Using Eloquent model lifecycle hooks (`creating`, `updating`, `deleting`), preventing updates to immutable attributes, creating composite indexes, and writing clean rollbacks.

## Idea
Migrations, casts and Eloquent lifecycle events together.

## Statement
Build `Patient` and `Visit`: generate a patient `code` in `creating`, block changes to it in `updating`, delete the patient's visits in `deleting`, and index `(patient_id, visited_at)`.

## Detailed Contract

### Migration (`database/migrations/2026_12_26_000001_create_patients_and_visits_tables.php`)
- **`patients` table**:
  - `id`
  - `code` (string, unique)
  - `name` (string)
  - `date_of_birth` (date, nullable)
  - `timestamps`
- **`visits` table**:
  - `id`
  - `patient_id` (`foreignId('patient_id')->constrained('patients')` — do **not** use `cascadeOnDelete()` so deletion is handled by the model's `deleting` hook)
  - `visited_at` (timestamp)
  - `notes` (text, nullable)
  - `timestamps`
  - Composite index on `['patient_id', 'visited_at']`
- **`down()`**: Drops `visits` then `patients`.

### Models
- **`App\Models\Patient`**:
  - `$fillable = ['name', 'date_of_birth', 'code']`
  - `casts()`: `date_of_birth => 'date'`
  - `visits(): HasMany`
  - Lifecycle hooks in `booted()`:
    - `creating`: Automatically generates a unique, non-empty `code` (e.g. `'PAT-' . strtoupper(Str::random(8))`).
    - `updating`: Prevents modifying `code` (if dirty, restores `$patient->getOriginal('code')`).
    - `deleting`: Deletes only this patient's visits (`$patient->visits()->delete()`).
- **`App\Models\Visit`**:
  - `$fillable = ['patient_id', 'visited_at', 'notes']`
  - `casts()`: `visited_at => 'datetime'`
  - `patient(): BelongsTo`

## Test Cases
- [ ] `code` is automatically generated and unique
- [ ] Changing `code` on update has no effect
- [ ] Deleting a patient removes only their visits
- [ ] The composite index on `(patient_id, visited_at)` exists
- [ ] `migrate:rollback` restores the previous schema
