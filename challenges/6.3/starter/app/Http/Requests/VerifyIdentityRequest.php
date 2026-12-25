<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyIdentityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // TODO: Add bail rules for full_name and national_id using EgyptianNationalId.
        return [];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        // TODO: Return friendly attribute names for full_name and national_id.
        return [];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        // TODO: Return custom messages using :attribute.
        return [];
    }
}
