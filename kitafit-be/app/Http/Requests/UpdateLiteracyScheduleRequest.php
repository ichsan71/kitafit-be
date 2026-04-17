<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLiteracyScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('schedule')->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'scheduled_date' => ['sometimes', 'date'],
            'scheduled_time' => ['sometimes', 'date_format:H:i'],
            'is_completed' => ['sometimes', 'boolean'],
        ];
    }
}
