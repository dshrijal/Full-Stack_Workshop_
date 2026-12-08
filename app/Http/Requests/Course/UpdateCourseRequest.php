<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'nullable|string|max:50',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
