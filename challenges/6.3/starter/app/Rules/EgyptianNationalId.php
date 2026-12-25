<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class EgyptianNationalId implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // TODO: Verify 14 digits, century 2 (1900s) or 3 (2000s), and checkdate(month, day, year).
        // Call $fail('The :attribute must be a valid 14-digit Egyptian National ID with a valid birth date.'); on failure.
    }
}
