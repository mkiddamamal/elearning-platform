<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'is_active' => 'sometimes|boolean',
            'role'      => 'sometimes|in:student,professor,admin',
        ];
    }

    public function messages(): array
    {
        return [
            'role.in' => 'Le rôle doit être student, professor ou admin.',
        ];
    }
}
