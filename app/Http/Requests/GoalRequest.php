<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:100'],
            'progress' => ['required', 'integer', 'between:0,100'],
            'deadline' => ['nullable', 'date'],
            'user_id' => ['prohibited'],
            'status' => ['prohibited'],
        ];
    }
}
