<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    // Validation rules
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'nullable', 'in:pending,in-progress,completed'],
            'priority' => ['sometimes', 'nullable', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ];
    }

    // Custom validation messages
    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required.',
            'title.max' => 'Task title cannot exceed 100 characters.',

            'status.in' => 'Invalid task status selected.',
            'priority.in' => 'Invalid task priority selected.',

            'due_date.date' => 'Due date must be a valid date.',
        ];
    }
}
