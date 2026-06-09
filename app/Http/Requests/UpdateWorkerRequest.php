<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'nullable|exists:users,id',
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:workers,email,' . $this->route('worker'),
            'phone' => 'nullable|string|max:20',
            'role' => 'sometimes|string|max:255',
            'hire_date' => 'sometimes|date',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'sometimes|in:active,inactive,terminated',
        ];
    }
}
