<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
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
        // TODO: Validate student_name, subject taught by route('tutor'), future scheduled_at, and duration_minutes (60 or 90).
        return [];
    }
}
