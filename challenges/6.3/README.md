# 6.3 Custom Rule & Messages

**Topic:** Module 6: Validation & Form Requests

## Purpose
Implement a reusable `EgyptianNationalId` validation rule that checks 14 digits and a valid embedded birth date, paired with `bail` and friendly attribute names.

## What You'll Learn
Building custom `ValidationRule` classes, using `bail` to stop at the first failure per field, and customizing validation messages and attribute names.

## Idea

Custom validation messages, `bail`, and a reusable `ValidationRule`.

## Statement

Create an `EgyptianNationalId` rule (14 digits with a valid birth date) and use it inside `VerifyIdentityRequest` with `bail`, custom messages, and friendly attribute names.

## Detailed Contract

### Custom Rule

- **Class:** `App\Rules\EgyptianNationalId` (`app/Rules/EgyptianNationalId.php`)
- Implements `Illuminate\Contracts\Validation\ValidationRule`.
- Validation checks:
  1. Value must be a string of exactly 14 ASCII digits (`/^\d{14}$/`).
  2. Digit 0 (century): `'2'` means `1900`s, `'3'` means `2000`s (any other century digit is invalid).
  3. Digits 1-2: year (`YY`), digits 3-4: month (`MM`), digits 5-6: day (`DD`).
  4. `checkdate((int) $month, (int) $day, $century + (int) $year)` must return `true`.
  5. On failure, call `$fail('The :attribute must be a valid 14-digit Egyptian National ID with a valid birth date.');`.

### Form Request

- **Class:** `App\Http\Requests\VerifyIdentityRequest` (`app/Http/Requests/VerifyIdentityRequest.php`)
- **`rules()`:**
  - `full_name`: `['bail', 'required', 'string', 'min:3']`
  - `national_id`: `['bail', 'required', 'string', 'size:14', new EgyptianNationalId()]`
- **`attributes()`:**
  - `'full_name' => 'Full Name'`
  - `'national_id' => 'Egyptian National ID'`
- **`messages()`:**
  - Custom messages that reference `:attribute`, e.g.:
    - `'national_id.required' => 'The :attribute is required.'`
    - `'national_id.size' => 'The :attribute must be exactly 14 digits.'`

### Endpoint

- **Route:** `POST /api/verify-identity` -> `App\Http\Controllers\IdentityController@store`
- Returns `200 OK` with `{"status": "verified", "national_id": "..."}`.

## Test Cases

- [ ] A valid 14-digit Egyptian National ID passes (200)
- [ ] An impossible date (e.g. Feb 30 or month 13) fails (422)
- [ ] `bail` gives at most one error per field
- [ ] Error messages use the friendly attribute name (`Egyptian National ID`, `Full Name`)
