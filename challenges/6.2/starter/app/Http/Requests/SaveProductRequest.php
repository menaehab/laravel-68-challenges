<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        // TODO: Allow authenticated user on create; require product owner on update.
        return false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // TODO: Validate name, unique sku ignoring current route('product'), and price.
        return [];
    }
}
